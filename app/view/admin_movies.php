<?php
requireAdmin();
$movieDAO = new MovieDAO();

$q       = trim($_GET['q'] ?? '');
$perPage = 20;
$total   = $movieDAO->countSearch($q);
$pages   = max(1, (int) ceil($total / $perPage));
$p       = min($pages, max(1, (int) ($_GET['p'] ?? 1)));
$movies  = $movieDAO->search($q, $perPage, ($p - 1) * $perPage);
?>
<div class="container admin-page">

    <div class="page-head">
        <h1 class="page-title">🎬 Gestion des films</h1>
        <div class="head-actions">
            <span class="count-chip"><?= number_format($total, 0, ',', ' ') ?> films</span>
            <a href="/cinemiza/index.php?page=admin_movie_add" class="btn-add">➕ Ajouter un film</a>
        </div>
    </div>

    <?php showFlash(); ?>

    <form method="GET" action="/cinemiza/index.php" class="search-bar">
        <input type="hidden" name="page" value="admin_movies">
        <div class="search-field">
            <span class="search-icon">🔍</span>
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher un titre…">
        </div>
        <button type="submit" class="btn-search">Rechercher</button>
        <?php if ($q !== ''): ?>
            <a href="/cinemiza/index.php?page=admin_movies" class="btn-reset">✕ Réinitialiser</a>
        <?php endif; ?>
    </form>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Affiche</th>
                        <th>Titre</th>
                        <th>Note</th>
                        <th>Genres</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movies as $movie): ?>
                        <?php
                        $rating = (float)($movie['vote_average'] ?? 0);
                        $ratingClass = $rating >= 7 ? 'rate-high' : ($rating > 0 ? 'rate-mid' : 'rate-none');
                        $genreList = array_filter(array_map('trim', explode(',', (string)($movie['genres'] ?? ''))));
                        ?>
                        <tr>
                            <td class="col-id">#<?= (int)$movie['id'] ?></td>
                            <td>
                                <?php if (!empty($movie['poster_path'])): ?>
                                    <img class="poster-thumb"
                                         src="https://image.tmdb.org/t/p/w92<?= e($movie['poster_path']) ?>"
                                         alt="" loading="lazy">
                                <?php else: ?>
                                    <span class="poster-thumb poster-empty">🎞️</span>
                                <?php endif; ?>
                            </td>
                            <td class="col-title"><strong><?= e($movie['title']) ?></strong></td>
                            <td>
                                <span class="rate-badge <?= $ratingClass ?>">
                                    <?= $rating > 0 ? '⭐ ' . number_format($rating, 1) : '—' ?>
                                </span>
                            </td>
                            <td>
                                <div class="chips">
                                    <?php foreach (array_slice($genreList, 0, 3) as $g): ?>
                                        <span class="chip"><?= e($g) ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($genreList) > 3): ?>
                                        <span class="chip chip-more">+<?= count($genreList) - 3 ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="col-actions">
                                <form method="POST" action="/cinemiza/api/delete_movie.php" class="inline-form"
                                      onsubmit="return confirm('Supprimer ce film ?')">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= (int)$movie['id'] ?>">
                                    <button type="submit" class="btn-danger">🗑️ Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$movies): ?>
                        <tr><td colspan="6" class="empty-row">Aucun film trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php renderPagination('admin_movies', $p, $pages, $q); ?>
</div>