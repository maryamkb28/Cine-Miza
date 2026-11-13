<?php
require_once __DIR__ . '/../core/bootstrap.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit;
}

$movieId = $_POST['movie_id'] ?? null;
$action = $_POST['action'] ?? 'add'; // 'add' ou 'remove'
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