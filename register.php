<?php
require __DIR__ . '/api/config.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
$notice = $_GET['message'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Animal Smith</title>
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

            <h1>Créer un compte</h1>
            <p class="auth-subtitle">Rejoignez Animal Smith en quelques secondes.</p>

            <?php if ($notice): ?>
                <div class="alert-box"><?= htmlspecialchars($notice) ?></div>
            <?php endif; ?>

            <form id="registerForm" class="auth-form">
                <input type="hidden" name="action" value="register">

                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input type="text" id="name" name="name" required placeholder="Jean Dupont">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="vous@email.com">
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required placeholder="Minimum 12 caractères" minlength="12">
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirmer le mot de passe</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Répétez votre mot de passe">
                </div>

                <button type="submit" class="btn btn-primary full-button">S'inscrire</button>
            </form>

            <p class="switch-link">
                Déjà membre ? <a href="login.php">Se connecter</a>
            </p>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async function (event) {
            event.preventDefault();
            const form = event.currentTarget;
            const password = form.querySelector('#password').value;
            const confirmPassword = form.querySelector('#confirmPassword').value;

            if (password !== confirmPassword) {
                alert('Les mots de passe ne correspondent pas.');
                return;
            }

            const formData = new FormData(form);

            try {
                const response = await fetch('api/auth.php', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    alert(result.message || 'Erreur lors de l\'inscription.');
                    return;
                }

                window.location.href = 'dashboard.php';
            } catch (error) {
                alert('Erreur réseau. Veuillez réessayer.');
            }
        });
    </script>
</body>
</html>
