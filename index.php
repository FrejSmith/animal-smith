<?php
require __DIR__ . '/api/config.php';
$currentUser = null;
if (!empty($_SESSION['user_id'])) {
    $currentUser = ['id' => $_SESSION['user_id'], 'name' => $_SESSION['user_name']];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animal Smith - Garde d'animaux</title>
    <meta name="description" content="Animal Smith prend soin de vos animaux avec des services de garde fiables, sécurisés et adaptés.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
                <a href="index.php" class="nav-link active">Accueil</a>
                <a href="services.php" class="nav-link">Nos services</a>
                <a href="pricing.php" class="nav-link">Tarifs</a>
                <a href="about.php" class="nav-link">À propos</a>
                <a href="faq.php" class="nav-link">FAQ</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>

            <div class="header-actions">
                <a href="reservation.php" class="btn btn-primary header-booking">
                    <i class="fa-regular fa-calendar"></i>
                    Réserver maintenant
                </a>

                <?php if ($currentUser): ?>
                    <a href="dashboard.php" class="account-button">
                        <i class="fa-regular fa-user"></i>
                        <span>Bonjour, <?= htmlspecialchars($currentUser['name']) ?></span>
                        <i class="fa-solid fa-chevron-down arrow"></i>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="account-button">
                        <i class="fa-regular fa-user"></i>
                        <span>Mon compte</span>
                        <i class="fa-solid fa-chevron-down arrow"></i>
                    </a>
                <?php endif; ?>
            </div>

            <button class="mobile-menu-button" id="mobileMenuButton" aria-label="Ouvrir le menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <main>
        <section class="hero" id="accueil">
            <div class="container hero-container">
                <div class="hero-content">
                    <div class="hero-decoration"></div>
                    <h1>Le meilleur endroit<br>pour faire garder<br><span>vos animaux</span></h1>
                    <p class="hero-description">
                        ANIMAL SMITH prend soin de vos compagnons comme s'ils étaient les nôtres.
                        Des services de garde fiables, sécurisés et adaptés à chaque animal.
                    </p>
                    <div class="hero-buttons">
                        <a href="reservation.php" class="btn btn-primary btn-large">
                            <i class="fa-regular fa-calendar"></i>
                            Réserver maintenant
                        </a>
                        <a href="services.php" class="btn btn-outline btn-large">
                            Découvrir nos services
                        </a>
                    </div>
                    <div class="reviews">
                        <div class="review-avatars">
                            <div class="avatar avatar-one"></div>
                            <div class="avatar avatar-two"></div>
                            <div class="avatar avatar-three"></div>
                        </div>
                        <div class="review-details">
                            <div class="rating">
                                <span class="stars">★★★★★</span>
                                <strong>4,9/5</strong>
                            </div>
                            <p>+500 propriétaires nous font confiance</p>
                        </div>
                    </div>
                </div>

                <div class="hero-image-wrapper">
                    <img src="assets/hero-animaux.svg" alt="Chien, chat et lapin" class="hero-image">
                    <div class="hero-image-overlay"></div>
                    <div class="floating-card card-security">
                        <div class="floating-icon green-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <h3>Sécurité garantie</h3>
                            <p>Vos animaux sont entre<br>de bonnes mains</p>
                        </div>
                    </div>
                    <div class="floating-card card-love">
                        <div class="floating-icon yellow-icon"><i class="fa-solid fa-heart"></i></div>
                        <div>
                            <h3>Amour & attention</h3>
                            <p>Des gardiens passionnés<br>et bienveillants</p>
                        </div>
                    </div>
                    <div class="floating-card card-photo">
                        <div class="floating-icon purple-icon"><i class="fa-solid fa-camera"></i></div>
                        <div>
                            <h3>Suivi personnalisé</h3>
                            <p>Des nouvelles et photos<br>pendant la garde</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="services-section section" id="services">
            <div class="container">
                <div class="section-heading">
                    <span class="section-label">NOS SERVICES</span>
                    <h2>Des services adaptés à chaque besoin</h2>
                    <p>Nous proposons une gamme complète de services pour assurer le bien-être de votre animal.</p>
                </div>

                <div class="services-grid">
                    <article class="service-card">
                        <div class="service-icon service-green"><i class="fa-solid fa-house-chimney"></i></div>
                        <div class="service-content">
                            <h3>Garde à domicile</h3>
                            <p>Votre animal reste dans un environnement chaleureux et sécurisé.</p>
                            <a href="services.php">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card">
                        <div class="service-icon service-yellow"><i class="fa-solid fa-person-walking"></i></div>
                        <div class="service-content">
                            <h3>Promenade</h3>
                            <p>Des promenades quotidiennes adaptées à l'énergie de votre chien.</p>
                            <a href="services.php">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card">
                        <div class="service-icon service-purple"><i class="fa-solid fa-cat"></i></div>
                        <div class="service-content">
                            <h3>Visite à domicile</h3>
                            <p>Visites et soins personnalisés pour vos chats et petits animaux.</p>
                            <a href="services.php">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card">
                        <div class="service-icon service-orange"><i class="fa-regular fa-calendar-days"></i></div>
                        <div class="service-content">
                            <h3>Garde longue durée</h3>
                            <p>Pour vos absences prolongées, nous assurons une garde en toute sérénité.</p>
                            <a href="services.php">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                    <article class="service-card">
                        <div class="service-icon service-blue"><i class="fa-solid fa-dog"></i></div>
                        <div class="service-content">
                            <h3>Garde week-end</h3>
                            <p>Besoin d'une solution pour le week-end ? On s'occupe de tout.</p>
                            <a href="services.php">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                </div>

                <div class="statistics-box" id="apropos">
                    <div class="stat-item">
                        <div class="stat-icon stat-green"><i class="fa-solid fa-user-group"></i></div>
                        <div><strong>500+</strong><span>Clients satisfaits</span></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon stat-yellow"><i class="fa-solid fa-paw"></i></div>
                        <div><strong>1000+</strong><span>Animaux gardés</span></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon stat-purple"><i class="fa-solid fa-shield-halved"></i></div>
                        <div><strong>5 ans</strong><span>D'expérience</span></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon stat-orange"><i class="fa-solid fa-star"></i></div>
                        <div><strong>4.9/5</strong><span>Note moyenne</span></div>
                    </div>
                    <div class="stat-cta" id="reservation">
                        <h3>Prêt à réserver ?</h3>
                        <p>Offrez à votre animal le meilleur</p>
                        <a href="reservation.php" class="btn btn-white"><i class="fa-regular fa-calendar"></i> Réserver maintenant</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="simple-section" id="tarifs">
            <div class="container">
                <span class="section-label">NOS TARIFS</span>
                <h2>Des prix transparents</h2>
                <p>Contactez-nous afin d'obtenir une estimation personnalisée selon les besoins de votre animal.</p>
            </div>
        </section>

        <section class="faq-section simple-section" id="faq">
            <div class="container">
                <span class="section-label">FAQ</span>
                <h2>Questions fréquentes</h2>
                <div class="faq-list">
                    <details>
                        <summary>Comment réserver une garde ?</summary>
                        <p>Cliquez sur le bouton « Réserver maintenant » et remplissez le formulaire de contact.</p>
                    </details>
                    <details>
                        <summary>Quels animaux acceptez-vous ?</summary>
                        <p>Nous gardons les chiens, chats et la plupart des petits animaux.</p>
                    </details>
                    <details>
                        <summary>Recevrai-je des nouvelles de mon animal ?</summary>
                        <p>Oui, vous recevez des nouvelles et des photos pendant toute la durée de la garde.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="contact-section simple-section" id="contact">
            <div class="container">
                <span class="section-label">CONTACT</span>
                <h2>Parlons de votre animal</h2>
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
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-container">
            <div class="footer-brand">
                <a href="index.php" class="logo">
                    <div class="logo-icon"><i class="fa-solid fa-paw"></i></div>
                    <div class="logo-text">
                        <strong>ANIMAL <span>SMITH</span></strong>
                        <small>Le bien-être de vos animaux</small>
                    </div>
                </a>
            </div>
            <p>© 2026 Animal Smith. Tous droits réservés.</p>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>
    </footer>

    <script src="main.js"></script>
</body>
</html>
