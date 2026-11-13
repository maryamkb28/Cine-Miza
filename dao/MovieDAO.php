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
}