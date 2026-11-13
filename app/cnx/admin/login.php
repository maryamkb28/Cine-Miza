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
    <title>Admin - CineMiza</title>
    <link rel="stylesheet" href="/cinemiza/app/css/style.css">
    <link rel="stylesheet" href="/cinemiza/app/css/auth.css">
</head>
<body>
    <h2 style="text-align:center; margin-top: 50px; color: var(--primary);">🛡️ Espace Administrateur</h2>
    <?php if ($error): ?>
        <p class="error" style="text-align:center; max-width:400px; margin: 20px auto;"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email Admin" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>