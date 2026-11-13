<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}

// Liste des genres (identique à celle des films)
$genresList = ['Action', 'Aventure', 'Animation', 'Comédie', 'Crime', 'Documentaire', 'Drame', 'Familial', 'Fantastique', 'Histoire', 'Horreur', 'Musique', 'Mystère', 'Romance', 'Science-Fiction', 'Téléfilm', 'Thriller', 'Guerre', 'Western'];

// Ici, vous devriez récupérer les préférences actuelles de l'utilisateur depuis la base
// Pour l'instant, on simule avec un tableau vide
$userPrefs = [];
?>

<div class="container">
    <h1 class="page-title">⚙️ Mes préférences</h1>
    <p style="margin-bottom: 30px; color: var(--text-muted);">
        Sélectionnez vos genres préférés pour que nous puissions vous recommander les meilleurs films.
    </p>

    <form method="POST" action="/cinemiza/api/preferences.php" class="preferences-form">
        <div class="genres-checkbox-grid">
            <?php foreach ($genresList as $genre): ?>
                <label class="genre-checkbox-label">
                    <input type="checkbox" name="genres[]" value="<?= $genre ?>"
                        <?= in_array($genre, $userPrefs) ? 'checked' : '' ?>>
                    <span><?= $genre ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 30px;">Enregistrer mes préférences</button>
    </form>
</div>