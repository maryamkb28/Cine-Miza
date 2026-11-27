<?php
requireAdmin();
extract((new AdminStatsService())->getDashboard());
// Variables : $totalUsers, $totalMovies, $totalFavorites, $newUsersWeek,
// $avgFavorites, $recentUsers, $topMovies, $topGenres, $maxGenre
?>
<div class="container admin-dashboard">

    <!-- En-tête -->
    <div class="dash-head">
        <div>
            <h1 class="page-title">🛡️ Tableau de Bord Administrateur</h1>
            <p class="dash-welcome">Bienvenue, <strong><?= e($_SESSION['username']) ?></strong>. Voici l'état de CinéMiza aujourd'hui.</p>
        </div>
        <span class="dash-date">📅 <?= date('d/m/Y') ?></span>
    </div>

    <?php showFlash(); ?>

    <!-- Statistiques -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <strong><?= (int)$totalUsers ?></strong>
                <span>Utilisateurs inscrits</span>
                <small class="stat-trend">+<?= (int)$newUsersWeek ?> cette semaine</small>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🎬</div>
            <div class="stat-info">
                <strong><?= number_format((int)$totalMovies, 0, ',', ' ') ?></strong>
                <span>Films dans la base</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">❤️</div>
            <div class="stat-info">
                <strong><?= (int)$totalFavorites ?></strong>
                <span>Favoris enregistrés</span>
                <small class="stat-trend">≈ <?= e($avgFavorites) ?> par utilisateur</small>
            </div>
        </div>
    </div>

    <!-- Panneaux -->
    <div class="dash-panels">

        <section class="dash-panel">
            <h2 class="panel-title"><span class="panel-icon">🆕</span> Derniers inscrits</h2>
            <ul class="panel-list">
                <?php foreach ($recentUsers as $u): ?>
                    <li class="user-row">
                        <span class="avatar <?= $u['role'] === 'admin' ? 'avatar-admin' : '' ?>">
                            <?= e(mb_strtoupper(mb_substr($u['username'], 0, 1))) ?>
                        </span>
                        <div class="user-main">
                            <strong><?= e($u['username']) ?></strong>
                            <span class="user-email"><?= e($u['email']) ?></span>
                        </div>
                        <small class="row-date"><?= date('d/m/Y', strtotime($u['created_at'])) ?></small>
                    </li>
                <?php endforeach; ?>
                <?php if (!$recentUsers): ?>
                    <li class="empty">Aucun utilisateur.</li>
                <?php endif; ?>
            </ul>
        </section>

        <section class="dash-panel">
            <h2 class="panel-title"><span class="panel-icon">🏆</span> Films les plus aimés</h2>
            <ul class="panel-list">
                <?php foreach ($topMovies as $i => $m): ?>
                    <li class="movie-row">
                        <span class="rank rank-<?= $i + 1 ?>"><?= $i + 1 ?></span>
                        <strong class="movie-title"><?= e($m['title']) ?></strong>
                        <span class="movie-count">❤️ <?= (int)$m['nb'] ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if (!$topMovies): ?>
                    <li class="empty">Aucun favori pour l'instant.</li>
                <?php endif; ?>
            </ul>
        </section>

        <section class="dash-panel">
            <h2 class="panel-title"><span class="panel-icon">🎭</span> Genres préférés</h2>
            <div class="genre-list">
                <?php foreach ($topGenres as $g): ?>
                    <div class="bar-row">
                        <span class="bar-label"><?= e($g['genre']) ?></span>
                        <div class="bar"><div style="width:<?= round($g['nb'] / $maxGenre * 100) ?>%"></div></div>
                        <span class="bar-count"><?= (int)$g['nb'] ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (!$topGenres): ?>
                    <p class="empty">Aucune préférence enregistrée.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Actions rapides -->
    <h2 class="dash-subtitle">Actions rapides</h2>
    <div class="quick-actions">
        <a href="/cinemiza/index.php?page=admin_users" class="qa-btn qa-green">👥 Gérer les utilisateurs</a>
        <a href="/cinemiza/index.php?page=admin_movies" class="qa-btn qa-bronze">🎬 Gérer les films</a>
        <a href="/cinemiza/index.php?page=landing" class="qa-btn qa-outline">🏠 Page publique</a>
    </div>
</div>