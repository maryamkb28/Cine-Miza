<?php
require_once __DIR__ . '/../core/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    http_response_code(403);
    exit('Requête invalide.');
}

$result = (new MovieService())->add($_POST);

if ($result['ok']) {
    unset($_SESSION['old_movie']);
    setFlash('success', "Film « {$result['title']} » ajouté avec succès.");
    header('Location: /cinemiza/index.php?page=admin_movies');
} else {
    $_SESSION['old_movie'] = $result['old'];
    setFlash('error', implode(' ', $result['errors']));
    header('Location: /cinemiza/index.php?page=admin_movie_add');
}
exit;