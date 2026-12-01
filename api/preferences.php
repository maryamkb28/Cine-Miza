<?php
require_once __DIR__ . '/../core/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /cinemiza/index.php?page=preferences');
    exit;
}

$genres  = $_POST['genres'] ?? [];
$service = new PreferenceService();
$debug   = '';

try {
    $ok = $service->save((int) $_SESSION['user_id'], is_array($genres) ? $genres : []);
    if (!$ok) {
        $debug = 'Choisis au moins un genre.';
    }
} catch (Throwable $e) {
    $ok    = false;
    $debug = $e->getMessage();   // à retirer en production
}

if ($ok) {
    header('Location: /cinemiza/index.php?page=home');
} else {
    $_SESSION['pref_debug'] = $debug;
    header('Location: /cinemiza/index.php?page=preferences&error=1');
}
exit;