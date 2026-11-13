<?php
require_once __DIR__ . '/../../../core/bootstrap.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $userDAO = new UserDAO();
    $user = $userDAO->findByEmail($email);

    if ($user) {
        // Pour un PFE, on affiche un message générique (pas de vrai envoi d'email)
        $message = "Si cet email existe, un lien de réinitialisation vous sera envoyé.";
        // Optionnel : générer un token de reset dans une nouvelle table
    } else {
        $message = "Si cet email existe, un lien de réinitialisation vous sera envoyé.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié - CineMiza</title>
    <link rel="stylesheet" href="/app/css/style.css">
    <link rel="stylesheet" href="/app/css/auth.css">
</head>
<body>
    <h2>🔑 Mot de passe oublié</h2>

    <?php if ($message): ?>
        <p class="success"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Votre email" required>
        <button type="submit">Envoyer le lien</button>
    </form>

    <a href="login.php">← Retour à la connexion</a>
</body>
</html>