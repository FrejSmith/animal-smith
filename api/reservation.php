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
$animal = trim((string) ($data['animal'] ?? ''));
// Champs envoyés par le front Vue (facultatifs pour rester compatible avec l'ancien formulaire)
$animalType = trim((string) ($data['animal_type'] ?? ''));
$notes = trim((string) ($data['notes'] ?? ''));
$service = trim((string) ($data['service'] ?? ''));
$jours = $data['jours'] ?? null;

// Le prix n'est JAMAIS repris du navigateur : il peut être modifié (DevTools, Postman...).
// Le serveur lit le tarif officiel dans la table "tarifs" et recalcule le prix lui-même.

if ($name === '' || $email === '' || $animal === '') {
    respond([
        'success' => false,
        'message' => 'Veuillez remplir tous les champs requis.',
    ], 400);
}

// Validation côté serveur : le JavaScript peut être contourné
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(['success' => false, 'message' => 'Adresse e-mail invalide.'], 400);
}

if (mb_strlen($name) > 150 || mb_strlen($animal) > 100 || mb_strlen($notes) > 2000) {
    respond(['success' => false, 'message' => 'Un des champs est trop long.'], 400);
}

// Liste blanche : seules ces espèces sont acceptées
$typesAutorises = ['', 'chien', 'chat', 'lapin'];
if (!in_array($animalType, $typesAutorises, true)) {
    respond(['success' => false, 'message' => "Type d'animal non pris en charge."], 400);
}

try {
    $pdo = getDbConnection();

    $prixTotal = null;
    $nbJours = null;
    if ($service !== '') {
        // Le tarif vient de la base : un service inconnu est refusé
        $stmtTarif = $pdo->prepare('SELECT prix, forfait FROM tarifs WHERE code = :code');
        $stmtTarif->execute([':code' => $service]);
        $tarif = $stmtTarif->fetch();
        if (!$tarif) {
            respond(['success' => false, 'message' => 'Service inconnu.'], 400);
        }

        if ((int) $tarif['forfait'] === 1) {
            $prixTotal = (float) $tarif['prix']; // forfait : le nombre de jours n'est pas pris en compte
        } else {
            // Entier entre 1 et 60 : refuse les quantités négatives, nulles, décimales ou énormes
            $nbJours = filter_var($jours, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 60]]);
            if ($nbJours === false) {
                respond(['success' => false, 'message' => 'Le nombre de jours doit être un entier entre 1 et 60.'], 400);
            }
            $prixTotal = (float) $tarif['prix'] * $nbJours;
        }
    }

    // Requête préparée : protège contre l'injection SQL
    $stmt = $pdo->prepare(
        'INSERT INTO reservations (user_id, name, email, animal, animal_type, notes, tarif_code, nb_jours, prix_total, created_at)
         VALUES (:user_id, :name, :email, :animal, :animal_type, :notes, :tarif_code, :nb_jours, :prix_total, NOW())'
    );

    $stmt->execute([
        ':user_id' => $_SESSION['user_id'] ?? null, // relie la réservation au compte si connecté
        ':name' => $name,
        ':email' => $email,
        ':animal' => $animal,
        ':animal_type' => $animalType !== '' ? $animalType : null,
        ':notes' => $notes !== '' ? $notes : null,
        ':tarif_code' => $service !== '' ? $service : null,
        ':nb_jours' => $nbJours,
        ':prix_total' => $prixTotal, // prix calculé par le serveur, pas par le navigateur
    ]);

    respond([
        'success' => true,
        'message' => 'Merci ' . $name . ' ! Votre demande pour ' . $animal . ' a bien été envoyée.',
        'prix_total' => $prixTotal, // le front affiche ce prix officiel dans la confirmation
    ]);
} catch (Throwable $e) {
    // Le détail de l'erreur va dans les logs du serveur, jamais dans la réponse
    error_log('reservation.php : ' . $e->getMessage());
    respond([
        'success' => false,
        'message' => 'Erreur serveur. Veuillez réessayer plus tard.',
    ], 500);
}
