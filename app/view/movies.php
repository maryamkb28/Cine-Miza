<?php
$movieDAO = new MovieDAO();

// 1. Liste des genres disponibles
$genresList = [
    'Tous',
    'Action',
    'Aventure',
    'Animation',
    'Comédie',
    'Crime',
    'Documentaire',
    'Drame',
    'Familial',
    'Fantastique',
    'Histoire',
    'Horreur',
    'Musique',
    'Mystère',
    'Romance',
    'Science-Fiction',
    'Téléfilm',
    'Thriller',
    'Guerre',
    'Western'
];
// 2. On regarde si l'utilisateur a cliqué sur un bouton (paramètre 'genre' dans l'URL)
$selectedGenre = $_GET['genre'] ?? 'Tous';

// 3. On récupère les films en fonction du genre sélectionné
if ($selectedGenre === 'Tous') {
    $movies = $movieDAO->getAll(50);
} else {
    // On utilise la fonction getByGenre qu'on a ajoutée dans MovieDAO
    $movies = $movieDAO->getByGenre($selectedGenre, 50);
}
?>

<div class="container">
    <h1 class="page-title">
        🎬 <?= $selectedGenre === 'Tous' ? 'Tous les films' : 'Films ' . htmlspecialchars($selectedGenre) ?>
    </h1>

    <!-- Barre de filtres par genre -->
    <div class="genre-filters">
        <?php foreach ($genresList as $genre): ?>
            <a href="index.php?page=movies&genre=<?= urlencode($genre) ?>"
               class="genre-btn <?= ($selectedGenre === $genre) ? 'active' : '' ?>">
                <?= htmlspecialchars($genre) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Grille de films -->
    <?php if (empty($movies)): ?>
        <p style="text-align:center; padding: 40px; color: var(--text-muted);">
            Aucun film trouvé pour ce genre.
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