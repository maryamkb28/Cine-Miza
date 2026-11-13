<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}

$favDAO = new FavoriteDAO();
$favorites = $favDAO->getUserFavorites($_SESSION['user_id']);
?>

<div class="container">
    <h1 class="page-title">❤️ Mes favoris</h1>

    <?php if (empty($favorites)): ?>
        <!-- Message s'il n'y a pas de favoris -->
        <div class="no-recos-message">
            <p>Vous n'avez pas encore de favoris. Ajoutez-en pour les retrouver ici !</p>
            <a href="/cinemiza/index.php?page=movies" class="btn-primary">Découvrir des films</a>
        </div>
    <?php else: ?>
        <div class="movies-grid">
            <?php foreach ($favorites as $movie): ?>
                <div class="movie-card">
                    <img src="https://image.tmdb.org/t/p/w500<?= htmlspecialchars($movie['poster_path']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">

                    <div class="movie-info">
                        <h3><?= htmlspecialchars($movie['title']) ?></h3>
                        <p>⭐ <?= $movie['vote_average'] ?>/10</p>
                    </div>

                    <a href="/cinemiza/index.php?page=movie-details&id=<?= $movie['id'] ?>" class="details-btn">Voir détails</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>