<?php
requireAdmin();
$old = $_SESSION['old_movie'] ?? [];
unset($_SESSION['old_movie']);
$oldGenres = $old['genres'] ?? [];
?>
<div class="container admin-page">

    <div class="page-head">
        <h1 class="page-title">➕ Ajouter un film</h1>
        <a href="/cinemiza/index.php?page=admin_movies" class="btn-reset">← Retour aux films</a>
    </div>

    <?php showFlash(); ?>

    <form method="POST" action="/cinemiza/api/add_movie.php" class="form-card">
        <?= csrfField() ?>

        <div class="form-layout">
            <div class="form-fields">
                <div class="field">
                    <label for="title">Titre du film *</label>
                    <input type="text" id="title" name="title" maxlength="255" required
                           value="<?= e($old['title'] ?? '') ?>" placeholder="Ex : Inception">
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="vote_average">Note (0 à 10)</label>
                        <input type="number" id="vote_average" name="vote_average" min="0" max="10" step="0.1"
                               value="<?= e($old['vote_average'] ?? '0') ?>">
                    </div>
                    <div class="field">
                        <label for="poster_path">Affiche (chemin TMDB)</label>
                        <input type="text" id="poster_path" name="poster_path"
                               value="<?= e($old['poster_path'] ?? '') ?>" placeholder="/abc123.jpg">
                    </div>
                </div>

                <div class="field">
                    <label>Genres * <small>(au moins un)</small></label>
                    <div class="genre-checks">
                       <?php foreach (MovieService::GENRES as $g): ?>
                            <label class="genre-check">
                                <input type="checkbox" name="genres[]" value="<?= e($g) ?>"
                                       <?= in_array($g, $oldGenres, true) ? 'checked' : '' ?>>
                                <span><?= e($g) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <aside class="poster-preview">
                <div class="preview-box" id="previewBox"><span>🎞️<br>Aperçu de l'affiche</span></div>
                <small>Colle le chemin de l'affiche donné par TMDB (commence par « / »).</small>
            </aside>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-search">💾 Enregistrer le film</button>
            <a href="/cinemiza/index.php?page=admin_movies" class="btn-reset">Annuler</a>
        </div>
    </form>
</div>

<script>
    const posterInput = document.getElementById('poster_path');
    const previewBox  = document.getElementById('previewBox');
    function updatePreview() {
        const v = posterInput.value.trim();
        if (/^\/[A-Za-z0-9._-]+\.(jpg|jpeg|png|webp)$/i.test(v)) {
            previewBox.innerHTML = '';
            const img = document.createElement('img');
            img.src = 'https://image.tmdb.org/t/p/w342' + v;
            img.alt = 'Aperçu';
            previewBox.appendChild(img);
        } else {
            previewBox.innerHTML = '<span>🎞️<br>Aperçu de l\'affiche</span>';
        }
    }
    posterInput.addEventListener('input', updatePreview);
    updatePreview();
</script>