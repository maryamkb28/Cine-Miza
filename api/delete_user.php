<?php
require_once __DIR__ . '/../core/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    http_response_code(403);
    exit('Requête invalide.');
}

$id     = (int) filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$result = (new UserService())->delete($id, (int) $_SESSION['user_id']);

setFlash($result['ok'] ? 'success' : 'error', $result['message']);
header('Location: /cinemiza/index.php?page=admin_users');
exit;