<?php
$id = $_GET['id'] ?? 0;
$movieDAO = new MovieDAO();
$movie = $movieDAO->findById($id);

if (!$movie) {
    echo "<div style='text-align:center; padding:50px;'><h2>Film introuvable.</h2><a href='/cinemiza/index.php?page=movies'>Retour aux films</a></div>";
    exit;
}
?>

<div class="movie-details-container">
    <!-- Colonne de gauche : L'affiche -->
    <div class="movie-poster">
        <img src="https://image.tmdb.org/t/p/w500<?= htmlspecialchars($movie->poster_path) ?>" alt="<?= htmlspecialchars($movie->title) ?>">
    </div>

    <!-- Colonne de droite : Les infos -->
    <div class="movie-details-info">
        <h1><?= htmlspecialchars($movie->title) ?></h1>


        <div class="movie-meta">
            <span class="rating">⭐ <?= $movie->vote_average ?>/10</span>
            <span>📅 <?= htmlspecialchars($movie->release_date) ?></span>
            <span>🎭 <?= htmlspecialchars($movie->genres) ?></span>
        </div>

     <div class="movie-overview">
         <h3>📖 Synopsis</h3>
         <p>
             <?= !empty($movie->overview) ? htmlspecialchars($movie->overview) : "Aucune description disponible pour ce film." ?>
         </p>
     </div>

        <!-- Bouton pour ajouter aux favoris -->
        <button class="btn-favorite" onclick="addToFavorites(<?= $movie->id ?>)">
            ❤️ Ajouter aux favoris
        </button>
    </div>
</div>