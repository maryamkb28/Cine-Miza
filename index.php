<?php
require_once __DIR__ . '/core/bootstrap.php';

// Landing : visiteurs, ou utilisateur connecté qui la demande explicitement
$wantsLanding = ($_GET['page'] ?? '') === 'landing';

if (!isset($_SESSION['user_id']) || $wantsLanding) {
    include __DIR__ . '/app/view/landing.php';
    exit;
}

$isAdmin    = ($_SESSION['role'] ?? '') === 'admin';
$adminPages = ['admin_dashboard', 'admin_users', 'admin_movies', 'admin_movie_add'];

// Par défaut : l'admin va au dashboard, l'utilisateur à l'accueil
$page = $_GET['page'] ?? ($isAdmin ? 'admin_dashboard' : 'home');

$allowedPages = array_merge([
    'home', 'movies', 'movie-details', 'recommendations', 'favorites',
    'profile', 'preferences', 'quiz', 'assistant', 'dashboard', 'welcome'
], $adminPages);

if (!in_array($page, $allowedPages, true)) {
    $page = $isAdmin ? 'admin_dashboard' : 'home';
}

$isAdminPage = in_array($page, $adminPages, true);

// Pages admin réservées aux admins
if ($isAdminPage && !$isAdmin) {
    header('Location: /cinemiza/index.php?page=home');
    exit;
}

// ===== PAGE DE CHOIX (sans navbar, ni header, ni footer) =====
if ($page === 'welcome') {
    include __DIR__ . '/app/view/welcome.php';
    exit;
}

// Première connexion : seulement pour les utilisateurs normaux.
// Ces pages restent accessibles même sans préférences (c'est le choix de l'utilisateur).
$onboardingPages = ['preferences', 'quiz', 'assistant'];

if (!$isAdmin && !in_array($page, $onboardingPages, true)) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT COUNT(*) FROM user_preferences WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    if ((int) $stmt->fetchColumn() === 0) {
        // Pas de préférences -> on lui propose le choix (au lieu de l'envoyer direct aux préférences)
        header('Location: /cinemiza/index.php?page=welcome');
        exit;
    }
}

include __DIR__ . '/app/layouts/header.php';

// Navbar selon l'espace
if ($isAdminPage) {
    include __DIR__ . '/app/layouts/admin_navbar.php';
} else {
    include __DIR__ . '/app/layouts/navbar.php';
}

include __DIR__ . "/app/view/{$page}.php";
include __DIR__ . '/app/layouts/footer.php';