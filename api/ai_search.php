
<?php

require_once __DIR__ . '/../core/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'ok' => false,
        'error' => 'Connecte-toi pour utiliser l’assistant.'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    http_response_code(403);
    echo json_encode([
        'ok' => false,
        'error' => 'Requête invalide. Recharge la page.'
    ]);
    exit;
}

$userId = (int) $_SESSION['user_id'];
session_write_close();

try {
    $result = (new AiSearchService())->search(
        $userId,
        (string) ($_POST['query'] ?? '')
    );

    http_response_code($result['status'] ?? 200);
    unset($result['status']);

    echo json_encode(
        $result,
        JSON_UNESCAPED_UNICODE
    );

} catch (Throwable $e) {

    error_log('CineMiza AI ERROR: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'ok' => false,
        'error' => 'Erreur serveur : ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
