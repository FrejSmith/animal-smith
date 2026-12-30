<?php require __DIR__ . '/api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos services - Animal Smith</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header" id="header">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fa-solid fa-paw"></i></div>
                <div class="logo-text">
                    <strong>ANIMAL <span>SMITH</span></strong>
                    <small>Le bien-être de vos animaux, notre priorité</small>
                </div>
            </a>
            <nav class="navigation" id="navigation">
                <a href="index.php" class="nav-link">Accueil</a>
                <a href="services.php" class="nav-link active">Nos services</a>
                <a href="pricing.php" class="nav-link">Tarifs</a>
                <a href="about.php" class="nav-link">À propos</a>
                <a href="faq.php" class="nav-link">FAQ</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
            <div class="header-actions">
                <a href="reservation.php" class="btn btn-primary header-booking"><i class="fa-regular fa-calendar"></i> Réserver</a>
                <a href="login.php" class="account-button"><i class="fa-regular fa-user"></i><span>Mon compte</span></a>
            </div>
        </div>
    </header>

    <main class="page-main">
        <div class="container page-content">
            <span class="section-label">NOS SERVICES</span>
            <h1>Des soins pensé pour chaque animal</h1>
            <div class="info-grid">
                <article class="info-card">
                    <i class="fa-solid fa-house-chimney"></i>
                    <h2>Garde à domicile</h2>
                    <p>Votre animal reste dans son environnement naturel, avec une attention quotidienne et un suivi personnalisé.</p>
                </article>
                <article class="info-card">
                    <i class="fa-solid fa-person-walking"></i>
                    <h2>Promenade</h2>
                    <p>Promenades adaptées à son énergie, son niveau et ses besoins de socialisation.</p>
                </article>
                <article class="info-card">
                    <i class="fa-solid fa-cat"></i>
                    <h2>Visite à domicile</h2>
                    <p>Visites régulières, alimentation, jeux et vérification du confort de votre compagnon.</p>
                </article>
                <article class="info-card">
                    <i class="fa-regular fa-calendar-days"></i>
                    <h2>Garde longue durée</h2>
                    <p>Solution adaptée aux absences prolongées avec un suivi fiable et rassurant.</p>
                </article>
            </div>
            <div class="cta-row">
                <a href="reservation.php" class="btn btn-primary">Réserver maintenant</a>
                <a href="contact.php" class="btn btn-outline">Nous contacter</a>
            </div>
        </div>
    </main>
</body>
</html>
