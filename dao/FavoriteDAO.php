<?php
class FavoriteDAO {
    private $db;
    public function __construct() { $this->db = Database::getInstance(); }

    public function add($userId, $movieId) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO favorites (user_id, movie_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $movieId]);
    }

    public function remove($userId, $movieId) {
        $stmt = $this->db->prepare("DELETE FROM favorites WHERE user_id = ? AND movie_id = ?");
        return $stmt->execute([$userId, $movieId]);
    }

    public function getUserFavorites($userId) {
        $stmt = $this->db->prepare("SELECT m.* FROM movies m JOIN favorites f ON m.id = f.movie_id WHERE f.user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function countAll(): int {
        $db = Database::getInstance();
        return (int) $db->query("SELECT COUNT(*) FROM favorites")->fetchColumn();
    }

    public function topMovies(int $limit = 5): array {
        $db = Database::getInstance();
        $limit = max(1, $limit);
        return $db->query(
            "SELECT m.title, COUNT(f.movie_id) AS nb
             FROM movies m JOIN favorites f ON f.movie_id = m.id
             GROUP BY m.id, m.title ORDER BY nb DESC LIMIT $limit"
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}