<?php
require_once __DIR__ . '/../core/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => "Connecte-toi pour utiliser l'assistant."]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Requête invalide. Recharge la page.']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
session_write_close();   // l'appel à l'IA est long : on libère la session pour ne pas bloquer les autres pages

$result = (new AiSearchService())->search($userId, (string) ($_POST['query'] ?? ''));

http_response_code($result['status'] ?? 200);
unset($result['status']);
echo json_encode($result, JSON_UNESCAPED_UNICODE);