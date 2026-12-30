<?php
require __DIR__ . '/api/config.php';

if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: admin_login.php?message=' . urlencode('Accès réservé à l’administrateur.'));
    exit;
}

$pdo = getDbConnection();

$reservations = $pdo->query(
    'SELECT * FROM reservations ORDER BY created_at DESC LIMIT 20'
)->fetchAll();

$contacts = $pdo->query(
    'SELECT * FROM contacts ORDER BY created_at DESC LIMIT 20'
)->fetchAll();

$users = $pdo->query(
    'SELECT id, name, email, role FROM users ORDER BY created_at DESC LIMIT 20'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Animal Smith</title>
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
                    <small>Administration</small>
                </div>
            </a>

            <div class="header-actions">
                <a href="logout.php" class="btn btn-primary header-booking">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Déconnexion
                </a>
            </div>
        </div>
    </header>

    <main class="admin-page">
        <div class="container admin-shell">
            <div class="admin-header">
                <h1>Tableau de bord admin</h1>
                <a href="index.php" class="btn btn-outline">Retour au site</a>
            </div>

            <div class="admin-summary">
                <div class="summary-box">
                    <span>Réservations</span>
                    <strong><?= count($reservations) ?></strong>
                </div>
                <div class="summary-box">
                    <span>Messages reçus</span>
                    <strong><?= count($contacts) ?></strong>
                </div>
                <div class="summary-box">
                    <span>Utilisateurs</span>
                    <strong><?= count($users) ?></strong>
                </div>
            </div>

            <section>
                <h2>Réservations récentes</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Animal</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reservations)): ?>
                            <tr><td colspan="4">Aucune réservation pour le moment.</td></tr>
                        <?php else: ?>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td><?= htmlspecialchars($reservation['name']) ?></td>
                                    <td><?= htmlspecialchars($reservation['email']) ?></td>
                                    <td><?= htmlspecialchars($reservation['animal']) ?></td>
                                    <td><?= htmlspecialchars($reservation['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Messages de contact</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($contacts)): ?>
                            <tr><td colspan="4">Aucun message pour le moment.</td></tr>
                        <?php else: ?>
                            <?php foreach ($contacts as $contact): ?>
                                <tr>
                                    <td><?= htmlspecialchars($contact['name']) ?></td>
                                    <td><?= htmlspecialchars($contact['email']) ?></td>
                                    <td><?= htmlspecialchars($contact['message']) ?></td>
                                    <td><?= htmlspecialchars($contact['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Utilisateurs</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </div>
    </main>
</body>
</html>
