<?php
require_once __DIR__ . '/../core/bootstrap.php';
requireAdmin();
header('Content-Type: text/plain; charset=utf-8');

try {
    $claude = new ClaudeClient();
    echo "OK, réponse de Claude : " . $claude->ask('Réponds en un seul mot.', 'Dis bonjour.', 50);
} catch (Throwable $e) {
    echo 'ERREUR : ' . $e->getMessage();
}