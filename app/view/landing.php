<?php
$isLogged = isset($_SESSION['user_id']);
$homeLink = (($_SESSION['role'] ?? '') === 'admin')
    ? '/cinemiza/index.php?page=admin_dashboard'
    : '/cinemiza/index.php?page=home';
$registerLink = '/cinemiza/app/cnx/user/register.php';
$ctaLink = $isLogged ? $homeLink : $registerLink;

$movieDAO = new MovieDAO();

// Films avec affiche, bien notés, sans contenu adulte, triés par note
$all = array_values(array_filter(
    $movieDAO->getAll(100),
    fn($m) => !empty($m->poster_path)
        && empty($m->adult)
        && (float) ($m->vote_average ?? 0) >= 6.5
));
usort($all, fn($a, $b) => $b->vote_average <=> $a->vote_average);

$topRated = array_slice($all, 0, 15);

// Mur d'affiches pour le fond (on répète si pas assez de films)
$wall = $topRated;
while (!empty($topRated) && count($wall) < 36) {
    $wall = array_merge($wall, $topRated);
}
$wall = array_slice($wall, 0, 36);

$genres = [
    ['💥', 'Action'], ['😂', 'Comédie'], ['🎭', 'Drame'], ['🚀', 'Science-Fiction'],
    ['🎨', 'Animation'], ['🧙', 'Fantastique'], ['🔪', 'Thriller'], ['💖', 'Romance'],
    ['🕵️', 'Crime'], ['🎵', 'Musique'], ['🧭', 'Aventure'], ['🤠', 'Western'],
];

$img = 'https://image.tmdb.org/t/p/';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CinéMiza - Des films choisis selon tes goûts</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/cinemiza/app/css/landing.css?v=<?= time() ?>">
</head>

<body class="landing">

    <!-- ===== HERO ===== -->
    <header class="lp-hero">
        <div class="lp-wall" aria-hidden="true">
            <?php foreach ($wall as $m): ?>
                <img src="<?= $img ?>w185<?= htmlspecialchars($m->poster_path) ?>" alt="" loading="lazy">
            <?php endforeach; ?>
        </div>
        <div class="lp-overlay"></div>

        <nav class="lp-nav">
            <a href="/cinemiza/index.php?page=landing" class="lp-logo">🎬 Ciné<span>Miza</span></a>
            <?php if ($isLogged): ?>
                <a href="<?= $homeLink ?>" class="lp-btn lp-btn-small">Mon espace</a>
            <?php else: ?>
                <a href="/cinemiza/app/cnx/user/login.php" class="lp-btn lp-btn-small">Se connecter</a>
            <?php endif; ?>
        </nav>

        <div class="lp-hero-content">
            <h1>Des films choisis<br>selon tes goûts</h1>
            <p>Dis-nous ce que tu aimes, on te recommande ton prochain film.</p>

            <?php if ($isLogged): ?>
                <a href="<?= $homeLink ?>" class="lp-btn lp-btn-big">Accéder à mon espace &nbsp;›</a>
            <?php else: ?>
                <a href="<?= $registerLink ?>" class="lp-btn lp-btn-big">Commencer &nbsp;›</a>
                <p class="lp-login-hint">
                    Déjà inscrit ? <a href="/cinemiza/app/cnx/user/login.php">Se connecter</a>
                </p>
            <?php endif; ?>
        </div>
    </header>

    <!-- ===== LES MIEUX NOTÉS ===== -->
    <?php if (!empty($topRated)): ?>
    <section class="lp-section lp-cinema-section">
        <div class="lp-row-head">
            <h2>Les mieux notés</h2>
            <div class="lp-arrows">
                <button type="button" class="lp-arrow" id="lpPrev" aria-label="Précédent">‹</button>
                <button type="button" class="lp-arrow" id="lpNext" aria-label="Suivant">›</button>
            </div>
        </div>

        <div class="lp-carousel" id="lpCarousel">
            <?php foreach ($topRated as $m): ?>
                <a href="<?= $ctaLink ?>" class="lp-card">
                    <img src="<?= $img ?>w342<?= htmlspecialchars($m->poster_path) ?>"
                         alt="<?= htmlspecialchars($m->title) ?>" loading="lazy">
                    <div class="lp-card-info">
                        <h3><?= htmlspecialchars($m->title) ?></h3>
                        <span>⭐ <?= number_format((float) $m->vote_average, 1) ?>/10</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- ===== POUR TOUS LES GOÛTS ===== -->
    <section class="lp-section lp-cinema-section">
        <h2>Pour tous les goûts</h2>
        <div class="lp-genres">
            <?php foreach ($genres as [$icon, $name]): ?>
                <a href="<?= $ctaLink ?>" class="lp-genre">
                    <span><?= $icon ?></span> <?= htmlspecialchars($name) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ===== COMMENT ÇA MARCHE ===== -->
    <section class="lp-section lp-cinema-section">
        <h2>Comment ça marche ?</h2>
        <div class="lp-steps">
            <div class="lp-step">
                <div class="lp-step-icon">📝</div>
                <h3>1. Crée ton compte</h3>
                <p>Inscris-toi en quelques secondes.</p>
            </div>
            <div class="lp-step">
                <div class="lp-step-icon">🎯</div>
                <h3>2. Dis-nous ce que tu aimes</h3>
                <p>Choisis tes genres ou réponds à un petit quiz.</p>
            </div>
            <div class="lp-step">
                <div class="lp-step-icon">✨</div>
                <h3>3. Reçois tes recommandations</h3>
                <p>Des films sur mesure, qui s'affinent avec tes favoris.</p>
            </div>
        </div>

        <div class="lp-final">
            <?php if ($isLogged): ?>
                <a href="<?= $homeLink ?>" class="lp-btn lp-btn-big">Retourner à mon espace &nbsp;›</a>
            <?php else: ?>
                <a href="<?= $registerLink ?>" class="lp-btn lp-btn-big">Créer mon compte &nbsp;›</a>
            <?php endif; ?>
        </div>
    </section>

    <footer class="lp-footer">© 2026 CinéMiza - PFE</footer>

    <script>
        const car = document.getElementById('lpCarousel');
        if (car) {
            const step = () => car.clientWidth * 0.8;
            document.getElementById('lpNext').onclick = () => car.scrollBy({ left:  step(), behavior: 'smooth' });
            document.getElementById('lpPrev').onclick = () => car.scrollBy({ left: -step(), behavior: 'smooth' });
        }
    </script>
</body>
</html>