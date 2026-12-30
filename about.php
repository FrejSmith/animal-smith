<?php require __DIR__ . '/api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - Animal Smith</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fa-solid fa-paw"></i></div>
                <div class="logo-text"><strong>ANIMAL <span>SMITH</span></strong><small>Le bien-être de vos animaux</small></div>
            </a>
            <nav class="navigation">
                <a href="index.php" class="nav-link">Accueil</a>
                <a href="services.php" class="nav-link">Services</a>
                <a href="pricing.php" class="nav-link">Tarifs</a>
                <a href="about.php" class="nav-link active">À propos</a>
                <a href="faq.php" class="nav-link">FAQ</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <a href="reservation.php" class="btn btn-primary header-booking">Réserver</a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <div class="container page-content text-page">
            <span class="section-label">À PROPOS</span>
            <h1>Une garde animale bienveillante et rassurante</h1>
            <p>Animal Smith a été créé pour offrir à chaque animal une attention douce, respectueuse et personnalisée. Nous croyons que le confort, la sécurité et l’affection sont essentiels à un bon séjour.</p>
            <p>Notre équipe veille à ce que chaque visite, promenade ou garde soit adaptée au tempérament, à l’âge et aux besoins spécifiques de votre compagnon.</p>
        </div>
    </main>
</body>
</html>
