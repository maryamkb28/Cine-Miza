<?php
require_once __DIR__ . '/../../../core/bootstrap.php';
$auth = new AuthService();
$auth->logout();
header('Location: /cinemiza/index.php'); // Redirection vers la page d'accueil
exit;