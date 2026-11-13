<?php
require_once __DIR__ . '/../../../core/bootstrap.php';

if (isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/index.php?page=home');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $auth = new AuthService();
    if ($auth->login($email, $password)) {
        // --- LOGIQUE DE REDIRECTION INTELLIGENTE ---
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) FROM user_preferences WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $hasPrefs = $stmt->fetchColumn() > 0;

        if (!$hasPrefs) {
            // Pas de préférences -> Direction le Quiz
            header('Location: /cinemiza/index.php?page=quiz');
        } else {
            // Déjà des préférences -> Direction l'Accueil
            header('Location: /cinemiza/index.php?page=home');
        }
        exit;
    }
    $error = 'Email ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - CinéMiza</title>
   <link rel="stylesheet" href="/cinemiza/app/css/style.css?v=<?= time() ?>">
   <link rel="stylesheet" href="/cinemiza/app/css/auth.css?v=<?= time() ?>">
</head>
<body class="auth-body">

    <main class="auth-wrapper">
        <div class="auth-brand">
            <div class="auth-brand-icon">🎬</div>
            <h1>Ciné<span>Miza</span></h1>
            <p>Chaque goût a son film.</p>
        </div>

        <div class="auth-card">
            <h2>Content de te revoir !</h2>
            <p class="auth-subtitle">Connecte-toi pour retrouver tes recommandations.</p>

            <?php if ($error): ?>
                <div class="auth-alert" role="alert">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form" autocomplete="on">
                <div class="auth-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           placeholder="exemple@email.com"
                           value="<?= htmlspecialchars($email) ?>"
                           autocomplete="email" required autofocus>
                </div>

                <div class="auth-field">
                    <label for="password">Mot de passe</label>
                    <div class="auth-password">
                        <input type="password" id="password" name="password"
                               placeholder="••••••••"
                               autocomplete="current-password" required>
                        <button type="button" class="auth-toggle" id="togglePwd"
                                aria-label="Afficher le mot de passe">👁️</button>
                    </div>
                </div>

                <a href="forgot-password.php" class="auth-forgot">Mot de passe oublié ?</a>

                <button type="submit" class="auth-submit">Se connecter</button>
            </form>

            <p class="auth-switch">
                Pas encore de compte ? <a href="register.php">Créer un compte</a>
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