<?php
require __DIR__ . '/api/config.php';
if (!empty($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'admin') {
    header('Location: admin.php');
    exit;
}
$notice = $_GET['message'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion admin - Animal Smith</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="auth-page">
    <div class="auth-shell">
        <div class="auth-card">
            <a href="index.php" class="logo auth-logo">
                <div class="logo-icon"><i class="fa-solid fa-paw"></i></div>
                <div class="logo-text">
                    <strong>ANIMAL <span>SMITH</span></strong>
                </div>
            </a>

            <h1>Admin</h1>
            <p class="auth-subtitle">Connexion à l'espace d'administration.</p>

            <?php if ($notice): ?>
                <div class="alert-box"><?= htmlspecialchars($notice) ?></div>
            <?php endif; ?>

            <form id="adminLoginForm" class="auth-form">
                <input type="hidden" name="action" value="admin_login">

                <div class="form-group">
                    <label for="email">Email admin</label>
                    <input type="email" id="email" name="email" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-primary full-button">Se connecter</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('adminLoginForm').addEventListener('submit', async function (event) {
            event.preventDefault();
            const form = event.currentTarget;
            const formData = new FormData(form);

            try {
                const response = await fetch('api/auth.php', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    alert(result.message || 'Erreur lors de la connexion admin.');
                    return;
                }

                window.location.href = 'admin.php';
            } catch (error) {
                alert('Erreur réseau. Veuillez réessayer.');
            }
        });
    </script>
</body>
</html>
