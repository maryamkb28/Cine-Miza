<?php
require_once __DIR__ . '/../core/bootstrap.php';

// 1. Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}

// 2. Vérifier que la requête est bien de type POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $genres = $_POST['genres'] ?? []; // Tableau des genres cochés (ou tableau vide)

    $db = Database::getInstance();

    // 3. On supprime les anciennes préférences de cet utilisateur
    $stmt = $db->prepare("DELETE FROM user_preferences WHERE user_id = ?");
    $stmt->execute([$userId]);

    // 4. On insère les nouvelles préférences
    if (!empty($genres)) {
        $stmt = $db->prepare("INSERT INTO user_preferences (user_id, genre) VALUES (?, ?)");
        foreach ($genres as $genre) {
            $stmt->execute([$userId, $genre]);
        }
    }

   header('Location: /cinemiza/index.php?page=recommendations');
   exit;
} else {
    // Si on accède au fichier directement sans POST, on redirige
    header('Location: /cinemiza/index.php?page=preferences');
    exit;
}