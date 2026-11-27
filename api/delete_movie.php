<?php
require_once __DIR__ . '/../core/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    http_response_code(403);
    exit('Requête invalide.');
}

$id = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$ok = (new MovieService())->delete($id);

setFlash($ok ? 'success' : 'error', $ok ? 'Film supprimé.' : 'Suppression impossible.');
header('Location: /cinemiza/index.php?page=admin_movies');
exit;