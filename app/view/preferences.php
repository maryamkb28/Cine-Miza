<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}

$genresList = ['Action', 'Aventure', 'Animation', 'Comédie', 'Crime', 'Documentaire', 'Drame', 'Familial', 'Fantastique', 'Histoire', 'Horreur', 'Musique', 'Mystère', 'Romance', 'Science-Fiction', 'Téléfilm', 'Thriller', 'Guerre', 'Western'];

// Préférences déjà enregistrées (cases pré-cochées)
$userPrefs = (new PreferenceService())->getGenres((int) $_SESSION['user_id']);
?>

<div class="container">
    <h1 class="page-title">⚙️ Mes préférences</h1>

    <?php if (isset($_GET['error'])): ?>
        <div style="background:#fee;border:1px solid #c00;padding:12px;border-radius:8px;margin-bottom:20px;">
            ⚠️ Enregistrement impossible.<br>
            <small><?= htmlspecialchars($_SESSION['pref_debug'] ?? 'Choisis au moins un genre.') ?></small>
        </div>
        <?php unset($_SESSION['pref_debug']); ?>
    <?php endif; ?>

    <p style="margin-bottom: 30px; color: var(--text-muted);">
        Sélectionnez vos genres préférés pour que nous puissions vous recommander les meilleurs films.
    </p>

    <form method="POST" action="/cinemiza/api/preferences.php" class="preferences-form">
        <div class="genres-checkbox-grid">
            <?php foreach ($genresList as $genre): ?>
                <label class="genre-checkbox-label">
                    <input type="checkbox" name="genres[]" value="<?= htmlspecialchars($genre) ?>"
                        <?= in_array($genre, $userPrefs, true) ? 'checked' : '' ?>>
                    <span><?= htmlspecialchars($genre) ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 30px;">Enregistrer mes préférences</button>
    </form>
</div>