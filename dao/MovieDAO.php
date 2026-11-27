<?php
class MovieDAO {
    private $db;
    public function __construct() { $this->db = Database::getInstance(); }

  public function getAll($limit = 20, $offset = 0) {
      $stmt = $this->db->prepare("SELECT * FROM movies ORDER BY vote_average DESC LIMIT :limit OFFSET :offset");

      // On force le type entier pour éviter les guillemets dans la requête SQL
      $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
      $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

      $stmt->execute();

      return array_map(fn($r) => new Movie($r), $stmt->fetchAll(PDO::FETCH_ASSOC));
  }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Movie($row) : null;
    }

    public function save(Movie $movie) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO movies (id, title, overview, poster_path, release_date, vote_average, genres) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$movie->id, $movie->title, $movie->overview, $movie->poster_path, $movie->release_date, $movie->vote_average, $movie->genres]);
    }
    public function getByGenre($genre, $limit = 50) {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE genres LIKE ? ORDER BY vote_average DESC LIMIT ?");
        $search = '%' . $genre . '%'; // Le % permet de trouver le genre même s'il y a d'autres mots
        $stmt->bindValue(1, $search, PDO::PARAM_STR);
        $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn($r) => new Movie($r), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    // Rechercher des films par titre
    public function searchByTitle($query, $limit = 50) {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE title LIKE ? ORDER BY vote_average DESC LIMIT ?");
        $search = '%' . $query . '%'; // Le % permet de trouver le mot n'importe où dans le titre
        $stmt->bindValue(1, $search, PDO::PARAM_STR);
        $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn($r) => new Movie($r), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    public function countAll(): int {
        $db = Database::getInstance();
        return (int) $db->query("SELECT COUNT(*) FROM movies")->fetchColumn();
    }

    public function countSearch(string $q = ''): int {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) FROM movies WHERE title LIKE ?");
        $stmt->execute(['%' . $q . '%']);
        return (int) $stmt->fetchColumn();
    }

    public function search(string $q, int $limit, int $offset): array {
        $db = Database::getInstance();
        $limit  = max(1, $limit);
        $offset = max(0, $offset);
        $stmt = $db->prepare(
            "SELECT * FROM movies WHERE title LIKE ? ORDER BY id DESC LIMIT $limit OFFSET $offset"
        );
        $stmt->execute(['%' . $q . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function existsByTitle(string $title): bool {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT 1 FROM movies WHERE title = ? LIMIT 1");
        $stmt->execute([$title]);
        return (bool) $stmt->fetchColumn();
    }

    public function nextId(): int {
        $db = Database::getInstance();
        return (int) $db->query("SELECT COALESCE(MAX(id), 0) + 1 FROM movies")->fetchColumn();
    }

    public function create(int $id, string $title, ?string $poster, float $rating, string $genres): bool {
        $db = Database::getInstance();
        $stmt = $db->prepare(
            "INSERT INTO movies (id, title, poster_path, vote_average, genres) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$id, $title, $poster, $rating, $genres]);
    }

    public function deleteWithFavorites(int $id): bool {
        $db = Database::getInstance();
        try {
            $db->beginTransaction();
            $db->prepare("DELETE FROM favorites WHERE movie_id = ?")->execute([$id]);
            $stmt = $db->prepare("DELETE FROM movies WHERE id = ?");
            $stmt->execute([$id]);
            $db->commit();
            return $stmt->rowCount() > 0;
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('MovieDAO::deleteWithFavorites ' . $e->getMessage());
            return false;
        }
    }
    /**
     * Cherche des films candidats selon des critères (genres, mots-clés, note, époque).
     * Retourne des tableaux associatifs triés par pertinence puis par note.
     */
    public function searchByCriteria(
        array $genres, array $keywords, ?float $minRating,
        ?int $yearFrom, ?int $yearTo, int $limit = 30
    ): array {
        $limit = max(1, min(60, $limit));
        $esc   = fn(string $s) => '%' . addcslashes($s, '%_\\') . '%';

        $score = []; $scoreParams = [];
        $match = []; $matchParams = [];

        foreach ($genres as $g) {
            $score[]       = '(genres LIKE ?) * 2';
            $scoreParams[] = $esc($g);
            $match[]       = 'genres LIKE ?';
            $matchParams[] = $esc($g);
        }
        foreach ($keywords as $k) {
            $score[] = '((title LIKE ?) OR (overview LIKE ?)) * 3';
            array_push($scoreParams, $esc($k), $esc($k));
            $match[] = '(title LIKE ? OR overview LIKE ?)';
            array_push($matchParams, $esc($k), $esc($k));
        }

        $where       = ["poster_path IS NOT NULL", "poster_path <> ''"];
        $whereParams = [];

        if ($match) {
            $where[]     = '(' . implode(' OR ', $match) . ')';
            $whereParams = $matchParams;
        }
        if ($minRating !== null) { $where[] = 'vote_average >= ?';       $whereParams[] = $minRating; }
        if ($yearFrom !== null)  { $where[] = 'YEAR(release_date) >= ?'; $whereParams[] = $yearFrom; }
        if ($yearTo !== null)    { $where[] = 'YEAR(release_date) <= ?'; $whereParams[] = $yearTo; }

        $sql = "SELECT id, title, overview, poster_path, release_date, vote_average, genres, ("
             . ($score ? implode(' + ', $score) : '0') . ") AS score
                FROM movies
                WHERE " . implode(' AND ', $where) . "
                ORDER BY score DESC, vote_average DESC
                LIMIT $limit";

        $db   = Database::getInstance();
        $stmt = $db->prepare($sql);
        $stmt->execute(array_merge($scoreParams, $whereParams));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}