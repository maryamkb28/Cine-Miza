<?php
$movieDAO = new MovieDAO();

// 1. Liste des genres
$genresList = ['Tous', 'Action', 'Aventure', 'Animation', 'Comédie', 'Crime', 'Documentaire', 'Drame', 'Familial', 'Fantastique', 'Histoire', 'Horreur', 'Musique', 'Mystère', 'Romance', 'Science-Fiction', 'Téléfilm', 'Thriller', 'Guerre', 'Western'];

// 2. Récupération des paramètres URL
$selectedGenre = $_GET['genre'] ?? 'Tous';
$searchQuery = trim($_GET['search'] ?? '');

// 3. Logique de récupération des films
if (!empty($searchQuery)) {
    // Si on a une recherche, on cherche par titre
    $movies = $movieDAO->searchByTitle($searchQuery);
} elseif ($selectedGenre === 'Tous') {
    // Sinon, si "Tous" est sélectionné
    $movies = $movieDAO->getAll(50);
} else {
    // Sinon, on filtre par genre
    $movies = $movieDAO->getByGenre($selectedGenre, 50);
}
?>

<div class="container">
    <h1 class="page-title">
        🎬 <?= !empty($searchQuery) ? 'Résultats pour "' . htmlspecialchars($searchQuery) . '"' : ($selectedGenre === 'Tous' ? 'Tous les films' : 'Films ' . htmlspecialchars($selectedGenre)) ?>
    </h1>

    <!-- BARRE DE RECHERCHE -->
    <form method="GET" action="/cinemiza/index.php" class="search-form">
        <input type="hidden" name="page" value="movies">
        <div class="search-input-group">
            <input type="text" name="search" placeholder="Rechercher un film par titre..." value="<?= htmlspecialchars($searchQuery) ?>">
            <button type="submit">🔍 Rechercher</button>
        </div>
        <?php if (!empty($searchQuery) || $selectedGenre !== 'Tous'): ?>
            <a href="/cinemiza/index.php?page=movies" class="btn-reset">❌ Réinitialiser</a>
        <?php endif; ?>
    </form>

    <!-- BOUTONS DE GENRES (On les cache si on est en train de chercher) -->
    <?php if (empty($searchQuery)): ?>
        <div class="genre-filters">
            <?php foreach ($genresList as $genre): ?>
                <a href="index.php?page=movies&genre=<?= urlencode($genre) ?>"
                   class="genre-btn <?= ($selectedGenre === $genre) ? 'active' : '' ?>">
                    <?= htmlspecialchars($genre) ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- GRILLE DE FILMS -->
    <?php if (empty($movies)): ?>
        <p style="text-align:center; padding: 40px; color: var(--text-muted); font-size: 18px;">
            Aucun film trouvé.
        </p>
    <?php else: ?>
        <div class="movies-grid">
            <?php foreach ($movies as $movie): ?>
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