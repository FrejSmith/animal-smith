<?php

require __DIR__ . '/config.php';

handlePreflight();

// GET api/tarifs.php : renvoie la grille tarifaire officielle (table "tarifs")
// Le front l'affiche ; le serveur s'en sert aussi pour recalculer le prix des réservations.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['success' => false, 'message' => 'Méthode non autorisée.'], 405);
}

try {
    $pdo = getDbConnection();
    $lignes = $pdo->query('SELECT code, nom, prix, unite, forfait, description FROM tarifs ORDER BY prix')->fetchAll();

    // Même format que l'ancien fichier tarifs.json, pour ne pas changer le front
    $tarifs = array_map(fn ($t) => [
        'id' => $t['code'],
        'nom' => $t['nom'],
        'prix' => (float) $t['prix'],
        'unite' => $t['unite'],
        'forfait' => (int) $t['forfait'] === 1,
        'description' => $t['description'],
    ], $lignes);

    respond(['success' => true, 'tarifs' => $tarifs]);
} catch (Throwable $e) {
    error_log('tarifs.php : ' . $e->getMessage());
    respond(['success' => false, 'message' => 'Erreur serveur. Veuillez réessayer plus tard.'], 500);
}
