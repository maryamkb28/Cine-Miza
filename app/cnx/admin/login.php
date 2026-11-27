<?php
require_once __DIR__ . '/../../../core/bootstrap.php';

if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: /cinemiza/index.php?page=admin_dashboard');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthService();
    if ($auth->login($_POST['email'], $_POST['password'])) {
        if ($_SESSION['role'] === 'admin') {
            header('Location: /cinemiza/index.php?page=admin_dashboard');
            exit;
        } else {
            $auth->logout();
            $error = "Accès refusé. Vous n'êtes pas administrateur.";
        }
    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - CinéMiza</title>
    <link rel="stylesheet" href="/cinemiza/app/css/style.css">
    <link rel="stylesheet" href="/cinemiza/app/css/auth.css?v=<?= time() ?>">
</head>
<body class="auth-body">

    <main class="auth-wrapper">
        <div class="auth-brand">
            <div class="auth-brand-icon">🛡️</div>
            <h1>Ciné<span>Miza</span> Admin</h1>
            <p>Espace réservé aux administrateurs.</p>
        </div>

        <div class="auth-card">
            <h2>Connexion Administrateur</h2>

            <?php if ($error): ?>
                <div class="auth-alert" role="alert">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="auth-field">
                    <label for="email">Email Admin</label>
                    <input type="email" id="email" name="email" placeholder="admin@cinemiza.com" required autofocus>
                </div>

                <div class="auth-field">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="auth-submit">Se connecter</button>
            </form>
        </div>

        <a href="/cinemiza/index.php" class="auth-back">← Retour à l'accueil</a>
    </main>

</body>
</html>