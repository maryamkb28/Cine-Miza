<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}

// Les admins n'ont pas besoin de ce choix
if (($_SESSION['role'] ?? '') === 'admin') {
    header('Location: /cinemiza/index.php?page=admin_dashboard');
    exit;
}

// A-t-il déjà des préférences ? (pour afficher un badge)
$db = Database::getInstance();
$stmt = $db->prepare("SELECT COUNT(*) FROM user_preferences WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$hasPrefs = $stmt->fetchColumn() > 0;

$name = $_SESSION['username'] ?? '';

$choices = [
    [
        'icon'  => '⚙️',
        'title' => 'Mes préférences',
        'text'  => 'Choisis directement tes genres favoris parmi la liste.',
        'link'  => '/cinemiza/index.php?page=preferences',
        'badge' => $hasPrefs ? 'Déjà configurées ✓' : '',
    ],
    [
        'icon'  => '🎯',
        'title' => 'Le quiz',
        'text'  => '4 questions rapides pour cerner tes goûts, sans te casser la tête.',
        'link'  => '/cinemiza/index.php?page=quiz',
        'badge' => '',
    ],
    [
        'icon'  => '🤖',
        'title' => "L'assistant IA",
        'text'  => 'Décris le film que tu veux avec tes mots, l\'IA le trouve pour toi.',
        'link'  => '/cinemiza/index.php?page=assistant',
        'badge' => 'Nouveau',
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenue - CinéMiza</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/cinemiza/app/css/welcome.css?v=<?= time() ?>">
</head>
<body class="wl-body">

    <main class="wl-wrapper">
        <div class="wl-brand">🎬 Ciné<span>Miza</span></div>

        <h1>Bienvenue<?= $name ? ', ' . htmlspecialchars($name) : '' ?> !</h1>
        <p class="wl-sub">Comment veux-tu que l'on trouve tes films ?</p>

        <div class="wl-grid">
            <?php foreach ($choices as $c): ?>
                <a href="<?= $c['link'] ?>" class="wl-card">
                    <?php if ($c['badge']): ?>
                        <span class="wl-badge"><?= htmlspecialchars($c['badge']) ?></span>
                    <?php endif; ?>
                    <div class="wl-icon"><?= $c['icon'] ?></div>
                    <h2><?= htmlspecialchars($c['title']) ?></h2>
                    <p><?= htmlspecialchars($c['text']) ?></p>
                    <span class="wl-go">Choisir &nbsp;›</span>
                </a>
            <?php endforeach; ?>
        </div>

        <a href="/cinemiza/index.php?page=home" class="wl-skip">Passer pour le moment, aller à l'accueil →</a>
    </main>

</body>
</html>