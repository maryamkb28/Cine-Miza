<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}

$db = Database::getInstance();
$stmt = $db->prepare("SELECT genre FROM user_preferences WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userPrefs = $stmt->fetchAll(PDO::FETCH_COLUMN);

$username = $_SESSION['username'] ?? 'Utilisateur';
$role     = $_SESSION['role'] ?? 'user';

// Emoji par genre (modifie les clés selon les noms exacts de ta base)
$genreIcons = [
    'Action' => '💥', 'Aventure' => '🧭', 'Animation' => '🎨', 'Comédie' => '😂',
    'Crime' => '🕵️', 'Documentaire' => '🎥', 'Drame' => '🎭', 'Familial' => '👨‍👩‍👧',
    'Fantastique' => '🧙', 'Histoire' => '📜', 'Horreur' => '👻', 'Musique' => '🎵',
    'Mystère' => '🔍', 'Romance' => '💖', 'Science-Fiction' => '🚀',
    'Thriller' => '🔪', 'Guerre' => '⚔️', 'Western' => '🤠',
];
?>

<div class="container">
    <h1 class="page-title">👤 Mon profil</h1>

    <div class="pf-card">
        <div class="pf-banner"></div>

        <div class="pf-avatar">
            <?= htmlspecialchars(mb_strtoupper(mb_substr($username, 0, 1))) ?>
        </div>

        <div class="pf-header">
            <h2 class="pf-name"><?= htmlspecialchars($username) ?></h2>
            <span class="pf-role"><?= htmlspecialchars(ucfirst($role)) ?></span>
        </div>

        <div class="pf-stats">
            <div class="pf-stat">
                <span class="pf-stat-number"><?= count($userPrefs) ?></span>
                <span class="pf-stat-label">Genre<?= count($userPrefs) > 1 ? 's' : '' ?> préféré<?= count($userPrefs) > 1 ? 's' : '' ?></span>
            </div>
        </div>

        <div class="pf-section">
            <h3 class="pf-section-title">🎬 Mes genres préférés</h3>

            <?php if (empty($userPrefs)): ?>
                <div class="pf-empty">
                    <p>Tu n'as pas encore choisi de genres.</p>
                    <p>Choisis-en pour recevoir des recommandations qui te ressemblent !</p>
                </div>
            <?php else: ?>
                <div class="pf-tags">
                    <?php foreach ($userPrefs as $genre): ?>
                        <span class="pf-tag">
                            <?= $genreIcons[$genre] ?? '🎞️' ?>
                            <?= htmlspecialchars($genre) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="pf-actions">
            <!-- Adapte ces liens à tes vraies pages -->
            <a href="/cinemiza/index.php?page=recommendations" class="btn-primary">
                ✨ Mes recommandations</a>
            <a href="/cinemiza/app/view/preferences.php" class="pf-btn pf-btn-outline">✏️ Modifier mes genres</a>
            <a href="/cinemiza/app/cnx/user/logout.php" class="pf-btn pf-btn-danger">Se déconnecter</a>
        </div>
    </div>
</div>