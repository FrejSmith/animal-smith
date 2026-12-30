<?php require __DIR__ . '/api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarifs - Animal Smith</title>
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
                <a href="pricing.php" class="nav-link active">Tarifs</a>
                <a href="about.php" class="nav-link">À propos</a>
                <a href="faq.php" class="nav-link">FAQ</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <a href="reservation.php" class="btn btn-primary header-booking">Réserver</a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <div class="container page-content pricing-wrap">
            <span class="section-label">NOS TARIFS</span>
            <h1>Des prix clairs et transparents</h1>
            <div class="pricing-grid">
                <div class="price-card">
                    <h3>Visite</h3>
                    <div class="price">25€</div>
                    <p>Pour un contrôle, promenade courte et temps de jeu.</p>
                </div>
                <div class="price-card featured">
                    <h3>Garde standard</h3>
                    <div class="price">45€ / jour</div>
                    <p>Pour un séjour de qualité, avec suivi quotidien.</p>
                </div>
                <div class="price-card">
                    <h3>Garde week-end</h3>
                    <div class="price">90€</div>
                    <p>Pour le week-end complet, avec soins et attention.</p>
                </div>
            </div>
            <div class="cta-row">
                <a href="reservation.php" class="btn btn-primary">Demander un devis</a>
            </div>
        </div>
    </main>
</body>
</html>
