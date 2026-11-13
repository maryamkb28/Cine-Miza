<?php
$movieDAO = new MovieDAO();
?>

<div class="container">

    <section class="hero hero-dashboard">
        <h1>Bonjour, <?= htmlspecialchars($_SESSION['username']) ?> ! 👋</h1>
        <p>Voici les films sélectionnés pour vous selon vos goûts.</p>
    </section>

    <!-- Aperçu des recommandations -->
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 40px 5% 20px;">
        <h2 class="section-title" style="padding: 0;">✨ Recommandations pour vous</h2>
        <a href="/cinemiza/index.php?page=recommendations" style="color: var(--primary); font-weight: 600; text-decoration: none;">
            Voir tout →
        </a>
    </div>

    <?php
    $recoService = new RecommendationService();
    $recos = $recoService->getRecommendations($_SESSION['user_id']);
    $recosPreview = array_slice($recos, 0, 4);

    if (empty($recosPreview)):
    ?>
        <p style="text-align:center; color: var(--text-muted); padding: 20px;">
            Ajoutez des films à vos favoris ou choisissez des genres pour voir vos recommandations !
        </p>
    <?php else: ?>
        <div class="movies-grid">
            <?php foreach ($recosPreview as $reco):
                $movie = $movieDAO->findById($reco['id']);
                if (!$movie) continue;
            ?>
                <div class="movie-card">
                    <img src="https://image.tmdb.org/t/p/w500<?= htmlspecialchars($movie->poster_path) ?>" alt="<?= htmlspecialchars($movie->title) ?>">
                    <div class="movie-info">
                        <h3><?= htmlspecialchars($movie->title) ?></h3>
                        <p>⭐ <?= $movie->vote_average ?>/10</p>
                    </div>
                    <a href="index.php?page=movie-details&id=<?= $movie->id ?>" class="details-btn">Voir détails</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <hr class="section-divider">

    <!-- Films populaires -->
    <div class="section-header">
        <h2 class="section-title">🎬 Films populaires</h2>
        <p class="section-subtitle">À découvrir en ce moment</p>
    </div>

    <?php $popularMovies = $movieDAO->getAll(10); ?>
    <div class="movies-grid">
        <?php foreach ($popularMovies as $movie): ?>
            <div class="movie-card">
                <img src="https://image.tmdb.org/t/p/w500<?= htmlspecialchars($movie->poster_path) ?>" alt="<?= htmlspecialchars($movie->title) ?>">
                <div class="movie-info">
                    <h3><?= htmlspecialchars($movie->title) ?></h3>
                    <p>⭐ <?= $movie->vote_average ?>/10</p>
                </div>
                <a href="index.php?page=movie-details&id=<?= $movie->id ?>" class="details-btn">Voir détails</a>
            </div>
        <?php endforeach; ?>
    </div>

</div>