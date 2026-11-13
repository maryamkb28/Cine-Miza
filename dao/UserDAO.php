<?php
class UserDAO {
    private $db;
    public function __construct() { $this->db = Database::getInstance(); }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new User($row) : null;
    }

    public function create(User $user) {
        // On insère dans les colonnes exactes de votre base
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password_hash, firstname, lastname, role) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $user->username,
            $user->email,
            $user->password, // Qui contient déjà le hash
            $user->firstname,
            $user->lastname,
            $user->role
        ]);
    }
}