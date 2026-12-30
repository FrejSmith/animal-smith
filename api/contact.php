<?php

require __DIR__ . '/config.php';

handlePreflight();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond([
        'success' => false,
        'message' => 'Méthode non autorisée.',
    ], 405);
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!is_array($data) || empty($data)) {
    $data = $_POST;
}

$name = trim((string) ($data['name'] ?? ''));
$email = trim((string) ($data['email'] ?? ''));
$message = trim((string) ($data['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
    respond([
        'success' => false,
        'message' => 'Veuillez remplir tous les champs requis.',
    ], 400);
}

// Validation côté serveur : le JavaScript peut être contourné
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(['success' => false, 'message' => 'Adresse e-mail invalide.'], 400);
}

if (mb_strlen($name) > 150 || mb_strlen($message) > 5000) {
    respond(['success' => false, 'message' => 'Un des champs est trop long.'], 400);
}

try {
    $pdo = getDbConnection();
    // Requête préparée : protège contre l'injection SQL
    $stmt = $pdo->prepare(
        'INSERT INTO contacts (user_id, name, email, message, created_at)
         VALUES (:user_id, :name, :email, :message, NOW())'
    );

    $stmt->execute([
        ':user_id' => $_SESSION['user_id'] ?? null,
        ':name' => $name,
        ':email' => $email,
        ':message' => $message,
    ]);

    respond([
        'success' => true,
        'message' => 'Merci ' . $name . ', votre message a bien été envoyé.',
    ]);
} catch (Throwable $e) {
    // Le détail de l'erreur va dans les logs du serveur, jamais dans la réponse
    error_log('contact.php : ' . $e->getMessage());
    respond([
        'success' => false,
        'message' => 'Erreur serveur. Veuillez réessayer plus tard.',
    ], 500);
}
