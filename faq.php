<?php require __DIR__ . '/api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Animal Smith</title>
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
                <a href="about.php" class="nav-link">À propos</a>
                <a href="faq.php" class="nav-link active">FAQ</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <a href="reservation.php" class="btn btn-primary header-booking">Réserver</a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <div class="container page-content text-page">
            <span class="section-label">FAQ</span>
            <h1>Questions fréquentes</h1>
            <div class="faq-list">
                <details>
                    <summary>Comment réserver une garde ?</summary>
                    <p>Rendez-vous sur la page réservation, remplissez le formulaire et notre équipe vous répondra rapidement.</p>
                </details>
                <details>
                    <summary>Quels animaux acceptez-vous ?</summary>
                    <p>Nous accueillons les chiens, chats, lapins et autres petits animaux selon les besoins.</p>
                </details>
                <details>
                    <summary>Recevrai-je des nouvelles pendant la garde ?</summary>
                    <p>Oui, des photos et des mises à jour sont envoyées régulièrement selon votre formule.</p>
                </details>
            </div>
        </div>
    </main>
</body>
</html>
