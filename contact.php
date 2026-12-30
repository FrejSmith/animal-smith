<?php require __DIR__ . '/api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Animal Smith</title>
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
                <a href="faq.php" class="nav-link">FAQ</a>
                <a href="contact.php" class="nav-link active">Contact</a>
            </nav>
            <div class="header-actions">
                <a href="reservation.php" class="btn btn-primary header-booking">Réserver</a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <div class="container page-content">
            <span class="section-label">CONTACT</span>
            <h1>Parlons de votre animal</h1>
            <form class="contact-form" id="contactForm">
                <div class="form-group">
                    <label for="name">Votre nom</label>
                    <input type="text" id="name" required placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label for="email">Votre email</label>
                    <input type="email" id="email" required placeholder="vous@email.com">
                </div>
                <div class="form-group full-width">
                    <label for="message">Votre message</label>
                    <textarea id="message" rows="5" required placeholder="Comment pouvons-nous vous aider ?"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Envoyer le message</button>
            </form>
        </div>
    </main>

    <script src="main.js"></script>
</body>
</html>
