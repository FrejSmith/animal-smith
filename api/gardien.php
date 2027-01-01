<?php
require __DIR__ . '/config.php';
handlePreflight();

// Espace gardien.
// GET  : les gardes en cours du gardien connecté, et ses dernières nouvelles publiées.
// POST : publier une nouvelle (message + photo facultative) pour l'une de SES gardes.
// Le rôle et l'identité viennent de la session (serveur), jamais du navigateur.

const TAILLE_MAX = 2 * 1024 * 1024; // 2 Mo (limite par défaut de PHP : upload_max_filesize)
const TYPES_AUTORISES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

if (empty($_SESSION['user_id'])) {
    respond(['success' => false, 'message' => 'Connexion requise.'], 401);
}
if (($_SESSION['user_role'] ?? '') !== 'gardien') {
    respond(['success' => false, 'message' => 'Cet espace est réservé aux gardiens.'], 403);
}

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare('SELECT id FROM gardiens WHERE user_id = :id AND actif = 1');
    $stmt->execute([':id' => (int) $_SESSION['user_id']]);
    $gardien = $stmt->fetch();
    if (!$gardien) {
        respond(['success' => false, 'message' => 'Profil gardien introuvable ou inactif.'], 403);
    }
    $gardienId = (int) $gardien['id'];

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Gardes en cours = réservations confirmées qui lui sont attribuées
        $stmt = $pdo->prepare(
            "SELECT r.id, r.animal, r.animal_type, r.nb_jours, r.created_at, u.name AS client, t.nom AS service
             FROM reservations r
             LEFT JOIN users u ON u.id = r.user_id
             LEFT JOIN tarifs t ON t.code = r.tarif_code
             WHERE r.gardien_id = :g AND r.status = 'confirmed'
             ORDER BY r.created_at DESC"
        );
        $stmt->execute([':g' => $gardienId]);
        $gardes = $stmt->fetchAll();

        $stmt = $pdo->prepare(
            'SELECT n.id, n.reservation_id, r.animal, n.message, n.photo_url, n.created_at
             FROM nouvelles n JOIN reservations r ON r.id = n.reservation_id
             WHERE r.gardien_id = :g ORDER BY n.created_at DESC LIMIT 20'
        );
        $stmt->execute([':g' => $gardienId]);
        respond(['success' => true, 'gardes' => $gardes, 'nouvelles' => $stmt->fetchAll()]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(['success' => false, 'message' => 'Méthode non autorisée.'], 405);
    }

    // ----- Publier une nouvelle (formulaire multipart : texte + fichier) -----
    $reservationId = filter_var($_POST['reservation_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $message = trim((string) ($_POST['message'] ?? ''));
    if ($reservationId === false) {
        respond(['success' => false, 'message' => 'Garde inconnue.'], 400);
    }
    if ($message === '' || mb_strlen($message) > 1000) {
        respond(['success' => false, 'message' => 'Le message doit contenir entre 1 et 1000 caractères.'], 400);
    }

    // La garde doit être une garde EN COURS de CE gardien : sinon, refus
    $stmt = $pdo->prepare("SELECT id FROM reservations WHERE id = :r AND gardien_id = :g AND status = 'confirmed'");
    $stmt->execute([':r' => $reservationId, ':g' => $gardienId]);
    if (!$stmt->fetch()) {
        respond(['success' => false, 'message' => 'Cette garde ne vous est pas attribuée.'], 403);
    }

    $photoUrl = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $fichier = $_FILES['photo'];
        if ($fichier['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($fichier['tmp_name'])) {
            respond(['success' => false, 'message' => "La photo n'a pas pu être envoyée."], 400);
        }
        if ($fichier['size'] > TAILLE_MAX) {
            respond(['success' => false, 'message' => 'La photo dépasse 2 Mo.'], 400);
        }
        // Le type est lu dans le CONTENU du fichier (finfo), pas dans son nom ni dans ce que dit le navigateur
        $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
        if (!isset(TYPES_AUTORISES[$type]) || @getimagesize($fichier['tmp_name']) === false) {
            respond(['success' => false, 'message' => 'Formats acceptés : JPEG, PNG ou WebP.'], 400);
        }
        // Nom aléatoire + extension imposée : impossible d'envoyer un script .php déguisé
        $dossier = dirname(__DIR__) . '/uploads/nouvelles';
        if (!is_dir($dossier) && !mkdir($dossier, 0755, true)) {
            throw new RuntimeException('Dossier uploads non inscriptible');
        }
        $nom = bin2hex(random_bytes(16)) . '.' . TYPES_AUTORISES[$type];
        if (!move_uploaded_file($fichier['tmp_name'], $dossier . '/' . $nom)) {
            throw new RuntimeException('Déplacement de la photo impossible');
        }
        $photoUrl = '/uploads/nouvelles/' . $nom;
    }

    $stmt = $pdo->prepare('INSERT INTO nouvelles (reservation_id, message, photo_url, created_at) VALUES (:r, :m, :p, NOW())');
    $stmt->execute([':r' => $reservationId, ':m' => $message, ':p' => $photoUrl]);

    respond(['success' => true, 'message' => 'Nouvelle publiée : le propriétaire la voit dans son espace.', 'photo_url' => $photoUrl]);
} catch (Throwable $e) {
    error_log('gardien.php : ' . $e->getMessage());
    respond(['success' => false, 'message' => 'Erreur serveur. Veuillez réessayer plus tard.'], 500);
}
