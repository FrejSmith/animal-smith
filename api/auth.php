<?php

require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Méthode non autorisée.'], 405);
}

$action = $_POST['action'] ?? '';
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

function redirectWithMessage(string $target, string $message): void
{
    header('Location: ' . $target . '?message=' . urlencode($message));
    exit;
}

try {
    $pdo = getDbConnection();

    if ($action === 'register') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirmPassword'] ?? '');

        if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
            throw new InvalidArgumentException('Veuillez remplir tous les champs.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse email invalide.');
        }

        if ($password !== $confirmPassword) {
            throw new InvalidArgumentException('Les mots de passe ne correspondent pas.');
        }

        // 12 caractères minimum (recommandation CNIL)
        if (strlen($password) < 12) {
            throw new InvalidArgumentException('Le mot de passe doit contenir au moins 12 caractères.');
        }

        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute([':email' => $email]);

        if ($check->fetch()) {
            throw new InvalidArgumentException('Cette adresse email est déjà utilisée.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, created_at) VALUES (:name, :email, :password, "client", NOW())');
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hash,
        ]);

        $userId = (int) $pdo->lastInsertId();
        session_regenerate_id(true); // nouvel identifiant de session : empêche la fixation de session
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'client';

        if ($isAjax) {
            respond(['success' => true, 'redirect' => 'dashboard.php', 'message' => 'Inscription réussie.']);
        }

        redirectWithMessage('../dashboard.php', 'Inscription réussie.');
    }

    if ($action === 'login') {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            throw new InvalidArgumentException('Veuillez remplir tous les champs.');
        }

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            throw new InvalidArgumentException('Identifiants invalides.');
        }

        session_regenerate_id(true); // nouvel identifiant de session après connexion
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        if ($isAjax) {
            respond(['success' => true, 'redirect' => 'dashboard.php', 'message' => 'Connexion réussie.']);
        }

        if ($user['role'] === 'admin') {
            redirectWithMessage('../admin.php', 'Connexion admin réussie.');
        }

        redirectWithMessage('../dashboard.php', 'Connexion réussie.');
    }

    if ($action === 'admin_login') {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            throw new InvalidArgumentException('Veuillez remplir tous les champs.');
        }

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password']) || $user['role'] !== 'admin') {
            throw new InvalidArgumentException('Identifiants admin invalides.');
        }

        session_regenerate_id(true); // nouvel identifiant de session après connexion
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = 'admin';

        if ($isAjax) {
            respond(['success' => true, 'redirect' => 'admin.php', 'message' => 'Connexion admin réussie.']);
        }

        redirectWithMessage('../admin.php', 'Connexion admin réussie.');
    }

    if ($action === 'logout') {
        session_unset();
        session_destroy();

        if ($isAjax) {
            respond(['success' => true, 'redirect' => 'index.php']);
        }

        header('Location: ../index.php');
        exit;
    }

    throw new InvalidArgumentException('Action inconnue.');
} catch (InvalidArgumentException $e) {
    // Erreur de saisie : on peut afficher le message à l'utilisateur
    if ($isAjax) {
        respond(['success' => false, 'message' => $e->getMessage()], 400);
    }

    redirectWithMessage('../login.php', $e->getMessage());
} catch (Throwable $e) {
    // Erreur technique (base de données...) : détail dans les logs, message générique pour l'utilisateur
    error_log('auth.php : ' . $e->getMessage());
    if ($isAjax) {
        respond(['success' => false, 'message' => 'Erreur serveur. Veuillez réessayer plus tard.'], 500);
    }

    redirectWithMessage('../login.php', 'Erreur serveur. Veuillez réessayer plus tard.');
}
