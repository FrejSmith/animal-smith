<?php require __DIR__ . '/api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - Animal Smith</title>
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
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <a href="login.php" class="account-button"><i class="fa-regular fa-user"></i><span>Mon compte</span></a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <div class="container page-content">
            <span class="section-label">RÉSERVATION</span>
            <h1>Réserver une garde</h1>
            <form id="bookingForm" class="contact-form">
                <div class="form-group">
                    <label for="bookingName">Votre nom</label>
                    <input type="text" id="bookingName" required>
                </div>
                <div class="form-group">
                    <label for="bookingEmail">Votre email</label>
                    <input type="email" id="bookingEmail" required>
                </div>
                <div class="form-group full-width">
                    <label for="animal">Type d'animal</label>
                    <select id="animal" required>
                        <option value="">Sélectionner</option>
                        <option value="chien">Chien</option>
                        <option value="chat">Chat</option>
                        <option value="lapin">Lapin</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary full-button">Envoyer ma demande</button>
            </form>
        </div>
    </main>

    <script src="main.js"></script>
</body>
</html>
