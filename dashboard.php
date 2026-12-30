<?php
require __DIR__ . '/api/config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php?message=' . urlencode('Veuillez vous connecter.'));
    exit;
}

$userName = $_SESSION['user_name'] ?? 'Client';
$userEmail = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace - Animal Smith</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fa-solid fa-paw"></i></div>
                <div class="logo-text">
                    <strong>ANIMAL <span>SMITH</span></strong>
                    <small>Le bien-être de vos animaux, notre priorité</small>
                </div>
            </a>
            <nav class="navigation">
                <a href="index.php" class="nav-link">Accueil</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="reservation.php" class="nav-link">Réservation</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <a href="logout.php" class="btn btn-primary header-booking">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Se déconnecter
                </a>
            </div>
        </div>
    </header>

    <main class="dashboard-page">
        <div class="container dashboard-shell">
            <div class="dashboard-card">
                <div class="dashboard-badge"><i class="fa-solid fa-user-check"></i> Compte client</div>
                <h1>Bienvenue, <?= htmlspecialchars($userName) ?> !</h1>
                <p>Votre espace personnel Animal Smith est prêt.</p>

                <div class="dashboard-info">
                    <div class="info-box">
                        <span>Nom</span>
                        <strong><?= htmlspecialchars($userName) ?></strong>
                    </div>
                    <div class="info-box">
                        <span>Email</span>
                        <strong><?= htmlspecialchars($userEmail) ?></strong>
                    </div>
                </div>

                <div class="dashboard-actions">
                    <a href="reservation.php" class="btn btn-primary"><i class="fa-regular fa-calendar"></i> Faire une réservation</a>
                    <a href="contact.php" class="btn btn-outline"><i class="fa-solid fa-message"></i> Contacter le service</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
