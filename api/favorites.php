<?php
require_once __DIR__ . '/../core/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    http_response_code(403);
    echo json_encode(['error' => 'Requête invalide']);
    exit;
}

$movieId = filter_input(INPUT_POST, 'movie_id', FILTER_VALIDATE_INT);
$action  = $_POST['action'] ?? 'add';
if (!$movieId) {
    http_response_code(400);
    echo json_encode(['error' => 'Film invalide']);
    exit;
}

$favDAO = new FavoriteDAO();
if ($action === 'add') {
    $favDAO->add($_SESSION['user_id'], $movieId);
    echo json_encode(['success' => true, 'message' => 'Ajouté aux favoris']);
} elseif ($action === 'remove') {
    $favDAO->remove($_SESSION['user_id'], $movieId);
    echo json_encode(['success' => true, 'message' => 'Retiré des favoris']);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Action invalide']);
}