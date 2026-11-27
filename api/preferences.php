<?php
require_once __DIR__ . '/../core/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    header('Location: /cinemiza/index.php?page=preferences');
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Nettoyage : uniquement des chaînes courtes, sans doublons, 20 max
$genres = array_filter((array)($_POST['genres'] ?? []), fn($g) => is_string($g) && $g !== '' && mb_strlen($g) <= 50);
$genres = array_slice(array_values(array_unique($genres)), 0, 20);

$db = Database::getInstance();
try {
    $db->beginTransaction();
    $db->prepare("DELETE FROM user_preferences WHERE user_id = ?")->execute([$userId]);
    $stmt = $db->prepare("INSERT INTO user_preferences (user_id, genre) VALUES (?, ?)");
    foreach ($genres as $genre) {
        $stmt->execute([$userId, $genre]);
    }
    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
}

header('Location: /cinemiza/index.php?page=recommendations');
exit;