<?php
if (!isset($_SESSION['user_id'])) {
    echo "<p>Veuillez vous connecter pour voir vos recommandations.</p>";
    exit;
}

$service = new RecommendationService();
$recos = $service->getRecommendations($_SESSION['user_id']);

$movieDAO = new MovieDAO();
?>

<div class="container">
    <h1 class="page-title">✨ Recommandations pour vous</h1>

    <?php if (empty($recos)): ?>
        <!-- Message s'il n'y a pas de recommandations -->
        <div class="no-recos-message">
            <p>Ajoutez des films à vos favoris pour recevoir des recommandations personnalisées !</p>
            <a href="/cinemiza/index.php?page=movies" class="btn-primary">Découvrir des films</a>
        </div>
    <?php else: ?>
        <!-- Grille de recommandations -->
        <div class="movies-grid">
            <?php foreach ($recos as $reco):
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
</div>