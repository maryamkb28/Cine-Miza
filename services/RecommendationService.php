<?php
class RecommendationService {
    private $pythonApiUrl;
    private $db;

    public function __construct() {
        $env = parse_ini_file(__DIR__ . '/../.env');
        $this->pythonApiUrl = $env['PYTHON_API_URL'] ?? 'http://127.0.0.1:5001';
        $this->db = Database::getInstance();
    }

    public function getRecommendations($userId) {
        // 1. Essayer de récupérer les recommandations via l'API Python (basées sur les favoris)
        $ch = curl_init("{$this->pythonApiUrl}/recommend/{$userId}");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 2); // Timeout court pour ne pas bloquer
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        // Si l'API Python renvoie des résultats, on les utilise
        if (!empty($data['recommendations'])) {
            return $data['recommendations'];
        }

        // 2. FALLBACK : Si pas de favoris, on utilise les genres préférés
        return $this->getRecommendationsByPreferences($userId);
    }

    private function getRecommendationsByPreferences($userId) {
        // Récupérer les genres de l'utilisateur
        $stmt = $this->db->prepare("SELECT genre FROM user_preferences WHERE user_id = ?");
        $stmt->execute([$userId]);
        $genres = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (empty($genres)) {
            return []; // Pas de genres, pas de recommandations
        }

        // Construire la requête SQL pour trouver des films dans ces genres
        $placeholders = implode(',', array_fill(0, count($genres), '?'));

        // On cherche les films qui correspondent à AU MOINS UN genre
        $sql = "SELECT DISTINCT id, title, poster_path, vote_average
                FROM movies
                WHERE ";
        $conditions = [];
        foreach ($genres as $genre) {
            $conditions[] = "genres LIKE ?";
        }
        $sql .= implode(" OR ", $conditions) . " ORDER BY vote_average DESC LIMIT 10";

        $stmt = $this->db->prepare($sql);

        // Binder les valeurs
        $i = 1;
        foreach ($genres as $genre) {
            $stmt->bindValue($i++, '%' . $genre . '%', PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}