<?php
require __DIR__ . '/config.php';
handlePreflight();

// GET api/moi.php : les données de l'espace client de l'utilisateur connecté.
// L'identité vient de la SESSION (côté serveur), jamais d'un paramètre envoyé par le navigateur :
// un client ne peut donc voir que SES réservations et SES nouvelles.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['success' => false, 'message' => 'Méthode non autorisée.'], 405);
}
if (empty($_SESSION['user_id'])) {
    respond(['success' => false, 'message' => 'Connexion requise.'], 401);
}

try {
    $pdo = getDbConnection();
    $id = (int) $_SESSION['user_id'];

    $stmt = $pdo->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $utilisateur = $stmt->fetch();
    if (!$utilisateur) {
        respond(['success' => false, 'message' => 'Connexion requise.'], 401);
    }

    $stmt = $pdo->prepare(
        'SELECT r.id, r.animal, r.animal_type, r.nb_jours, r.prix_total, r.status, r.created_at, t.nom AS service
         FROM reservations r
         LEFT JOIN tarifs t ON t.code = r.tarif_code
         WHERE r.user_id = :id
         ORDER BY r.created_at DESC'
    );
    $stmt->execute([':id' => $id]);
    $reservations = $stmt->fetchAll();

    // Nouvelles et photos publiées par le gardien, pour les réservations de ce client uniquement
    $stmt = $pdo->prepare(
        'SELECT n.id, n.reservation_id, r.animal, n.message, n.photo_url, n.created_at
         FROM nouvelles n
         JOIN reservations r ON r.id = n.reservation_id
         WHERE r.user_id = :id
         ORDER BY n.created_at DESC
         LIMIT 50'
    );
    $stmt->execute([':id' => $id]);
    $nouvelles = $stmt->fetchAll();

    respond(['success' => true, 'utilisateur' => $utilisateur, 'reservations' => $reservations, 'nouvelles' => $nouvelles]);
} catch (Throwable $e) {
    error_log('moi.php : ' . $e->getMessage());
    respond(['success' => false, 'message' => 'Erreur serveur. Veuillez réessayer plus tard.'], 500);
}
