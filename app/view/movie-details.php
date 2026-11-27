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

              <!-- ===== BOUTON BANDE ANNONCE YOUTUBE ===== -->
              <?php if (!empty($movie->youtube_key)): ?>
                  <div class="trailer-button-container">
                      <a href="https://www.youtube.com/watch?v=<?= htmlspecialchars($movie->youtube_key) ?>"
                         target="_blank"
                         class="btn-trailer">
                         ▶️ Voir la bande-annonce
                      </a>
                  </div>
              <?php endif; ?>

        <!-- ===== BOUTONS D'ACTION ===== -->
        <div class="movie-actions">
            <!-- Bouton Ajouter aux favoris -->
            <button class="btn-favorite" onclick="addToFavorites(<?= $movie->id ?>)">
                ❤️ Ajouter aux favoris
            </button>

            <!-- Bouton Regarder sur Hitv (Lien de recherche Google pour éviter l'erreur DNS) -->
            <a href="https://www.google.com/search?q=regarder+<?= urlencode($movie->title) ?>+streaming"
               target="_blank"
               class="btn-hitv">
                🍿 Chercher sur le Web
            </a>
        </div>
    </div>
</div>