<?php

require __DIR__ . '/config.php';
handlePreflight();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Méthode non autorisée.'], 405);
}

// Deux façons d'appeler l'API : formulaire HTML des pages PHP ($_POST),
// ou JSON envoyé par le front Vue (fetch). Dans les deux cas, on lit $input.
$input = $_POST;
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
if (empty($input)) {
    $json = json_decode((string) file_get_contents('php://input'), true);
    if (is_array($json)) {
        $input = $json;
        $isAjax = true; // le front Vue attend une réponse JSON
    }
}
$action = $input['action'] ?? '';

function redirectWithMessage(string $target, string $message): void
{
    header('Location: ' . $target . '?message=' . urlencode($message));
    exit;
}

try {
    $pdo = getDbConnection();

    if ($action === 'register') {
        $name = trim((string) ($input['name'] ?? ''));
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');
        $confirmPassword = (string) ($input['confirmPassword'] ?? '');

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
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');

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
            respond(['success' => true, 'redirect' => 'dashboard.php', 'message' => 'Connexion réussie.', 'role' => $user['role']]);
        }

        if ($user['role'] === 'admin') {
            redirectWithMessage('../admin.php', 'Connexion admin réussie.');
        }

        redirectWithMessage('../dashboard.php', 'Connexion réussie.');
    }

    if ($action === 'admin_login') {
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');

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

    // Mot de passe oublié : on crée un jeton à usage unique, valable 1 heure.
    // La réponse est TOUJOURS la même, que l'adresse existe ou non :
    // un attaquant ne peut pas savoir quels e-mails ont un compte.
    if ($action === 'forgot') {
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse email invalide.');
        }
        $reponse = ['success' => true, 'message' => 'Si un compte existe pour cette adresse, un e-mail de réinitialisation vient d\'être envoyé.'];

        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND is_active = 1 LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            $jeton = bin2hex(random_bytes(32)); // 64 caractères aléatoires, imprévisibles
            $pdo->prepare('DELETE FROM password_resets WHERE user_id = :id')->execute([':id' => $user['id']]);
            $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (:id, :hash, DATE_ADD(NOW(), INTERVAL 1 HOUR))')
                ->execute([':id' => $user['id'], ':hash' => hash('sha256', $jeton)]);

            $lien = (getenv('FRONT_URL') ?: 'http://localhost:5173') . '/reinitialiser?token=' . $jeton;
            // En production, on enverrait ce lien par e-mail (PHPMailer + SMTP).
            // En développement, il n'y a pas de serveur mail : on le renvoie pour pouvoir tester.
            if (getenv('APP_ENV') === 'dev') {
                $reponse['lien_dev'] = $lien;
            }
        }
        respond($reponse);
    }

    // Nouveau mot de passe : le jeton doit exister, ne pas être expiré ni déjà utilisé
    if ($action === 'reset') {
        $jeton = (string) ($input['token'] ?? '');
        $password = (string) ($input['password'] ?? '');
        $confirmPassword = (string) ($input['confirmPassword'] ?? '');

        if (!preg_match('/^[a-f0-9]{64}$/', $jeton)) {
            throw new InvalidArgumentException('Lien de réinitialisation invalide.');
        }
        if ($password !== $confirmPassword) {
            throw new InvalidArgumentException('Les mots de passe ne correspondent pas.');
        }
        if (strlen($password) < 12) {
            throw new InvalidArgumentException('Le mot de passe doit contenir au moins 12 caractères.');
        }

        $stmt = $pdo->prepare('SELECT id, user_id FROM password_resets WHERE token_hash = :hash AND used_at IS NULL AND expires_at > NOW() LIMIT 1');
        $stmt->execute([':hash' => hash('sha256', $jeton)]);
        $demande = $stmt->fetch();
        if (!$demande) {
            throw new InvalidArgumentException('Ce lien a expiré ou a déjà été utilisé. Faites une nouvelle demande.');
        }

        $pdo->beginTransaction(); // les deux écritures réussissent ensemble, ou aucune
        $pdo->prepare('UPDATE users SET password = :password WHERE id = :id')
            ->execute([':password' => password_hash($password, PASSWORD_DEFAULT), ':id' => $demande['user_id']]);
        $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = :id')->execute([':id' => $demande['id']]);
        $pdo->commit();

        respond(['success' => true, 'message' => 'Mot de passe modifié. Vous pouvez vous connecter.']);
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
