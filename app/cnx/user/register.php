<?php
require_once __DIR__ . '/../../../core/bootstrap.php';

// Si l'utilisateur est déjà connecté, on le redirige
if (isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/index.php?page=home');
    exit;
}

$error     = '';
$username  = '';
$firstname = '';
$lastname  = '';
$email     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname  = trim($_POST['lastname'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';

    if (empty($username) || empty($firstname) || empty($lastname) || empty($email)) {
        $error = 'Veuillez remplir tous les champs.';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        $auth = new AuthService();
        if ($auth->register($username, $firstname, $lastname, $email, $password)) {
            // --- CONNEXION AUTOMATIQUE + REDIRECTION QUIZ ---
            $auth->login($email, $password);
           header('Location: /cinemiza/index.php?page=welcome');
            exit;
        } else {
            $error = 'Cet email est déjà utilisé.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - CinéMiza</title>
    <link rel="stylesheet" href="/cinemiza/app/css/style.css">
    <link rel="stylesheet" href="/cinemiza/app/css/auth.css?v=<?= time() ?>">
</head>
<body class="auth-body">

    <main class="auth-wrapper auth-wrapper-wide">
        <div class="auth-brand">
            <div class="auth-brand-icon">🎬</div>
            <h1>Ciné<span>Miza</span></h1>
            <p>Chaque goût a son film.</p>
        </div>

        <div class="auth-card">
            <h2>Crée ton compte</h2>
            <p class="auth-subtitle">Rejoins CinéMiza et reçois des films faits pour toi.</p>

            <?php if ($error): ?>
                <div class="auth-alert" role="alert">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form" autocomplete="on">
                <div class="auth-field">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" id="username" name="username"
                           placeholder="ex : maryam_k"
                           value="<?= htmlspecialchars($username) ?>"
                           autocomplete="username" required autofocus>
                </div>

                <div class="auth-row">
                    <div class="auth-field">
                        <label for="firstname">Prénom</label>
                        <input type="text" id="firstname" name="firstname"
                               placeholder="Prénom"
                               value="<?= htmlspecialchars($firstname) ?>"
                               autocomplete="given-name" required>
                    </div>
                    <div class="auth-field">
                        <label for="lastname">Nom</label>
                        <input type="text" id="lastname" name="lastname"
                               placeholder="Nom"
                               value="<?= htmlspecialchars($lastname) ?>"
                               autocomplete="family-name" required>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           placeholder="exemple@email.com"
                           value="<?= htmlspecialchars($email) ?>"
                           autocomplete="email" required>
                </div>

                <div class="auth-field">
                    <label for="password">Mot de passe</label>
                    <div class="auth-password">
                        <input type="password" id="password" name="password"
                               placeholder="••••••••" minlength="6"
                               autocomplete="new-password" required>
                        <button type="button" class="auth-toggle" id="togglePwd"
                                aria-label="Afficher le mot de passe">👁️</button>
                    </div>
                    <small class="auth-hint">6 caractères minimum</small>
                </div>

                <button type="submit" class="auth-submit">S'inscrire</button>
            </form>

            <p class="auth-switch">
                Déjà un compte ? <a href="login.php">Se connecter</a>
            </p>
        </div>

        <a href="/cinemiza/index.php" class="auth-back">← Retour à l'accueil</a>
    </main>

    <script>
        const pwd = document.getElementById('password');
        const btn = document.getElementById('togglePwd');
        btn.addEventListener('click', () => {
            const show = pwd.type === 'password';
            pwd.type = show ? 'text' : 'password';
            btn.textContent = show ? '🙈' : '👁️';
            btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        });
    </script>
</body>
</html>