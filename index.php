<?php
require_once __DIR__ . '/core/bootstrap.php';

// Visiteur non connecté : page publique façon Netflix
if (!isset($_SESSION['user_id'])) {
    include __DIR__ . '/app/view/landing.php';
    exit;
}

$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'movies', 'movie-details', 'recommendations', 'favorites', 'profile', 'preferences', 'quiz', 'dashboard'];

if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

// 2. Première connexion : l'utilisateur doit d'abord choisir ses goûts
$onboardingPages = ['preferences', 'quiz'];

if (!in_array($page, $onboardingPages, true)) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT COUNT(*) FROM user_preferences WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    if ((int) $stmt->fetchColumn() === 0) {
        header('Location: /cinemiza/index.php?page=preferences');
        exit;
    }
}

include __DIR__ . '/app/layouts/header.php';
include __DIR__ . '/app/layouts/navbar.php';
include __DIR__ . "/app/view/{$page}.php";
include __DIR__ . '/app/layouts/footer.php';