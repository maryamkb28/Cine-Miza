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
    'profile', 'preferences', 'quiz', 'assistant', 'dashboard'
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

// Première connexion : seulement pour les utilisateurs normaux
$onboardingPages = ['preferences', 'quiz'];

if (!$isAdmin && !in_array($page, $onboardingPages, true)) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT COUNT(*) FROM user_preferences WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    if ((int) $stmt->fetchColumn() === 0) {
        header('Location: /cinemiza/index.php?page=preferences');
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