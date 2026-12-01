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
    try {
        $this->db->beginTransaction();

        // Générer un nouvel ID compatible avec TiDB
        $this->db->exec("INSERT INTO user_id_generator VALUES (NULL)");
        $id = (int) $this->db->lastInsertId();

        // Insérer le nouvel utilisateur
        $stmt = $this->db->prepare(
            "INSERT INTO users (id, username, email, password_hash, firstname, lastname, role)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $success = $stmt->execute([
            $id,
            $user->username,
            $user->email,
            $user->password,
            $user->firstname,
            $user->lastname,
            $user->role
        ]);

        $this->db->commit();
        return $success;

    } catch (Throwable $e) {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        error_log('UserDAO::create ' . $e->getMessage());
        return false;
    }
}


    /* ===================== Espace admin ===================== */

    public function countAll(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    public function countSince(int $days): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)");
        $stmt->execute([$days]);
        return (int) $stmt->fetchColumn();
    }

    public function latest(int $limit = 5): array {
        $limit = max(1, $limit);
        return $this->db->query(
            "SELECT username, email, role, created_at FROM users ORDER BY created_at DESC LIMIT $limit"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countSearch(string $q = ''): int {
        $like = '%' . $q . '%';
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE username LIKE ? OR email LIKE ?");
        $stmt->execute([$like, $like]);
        return (int) $stmt->fetchColumn();
    }

    public function search(string $q, int $limit, int $offset): array {
        $limit  = max(1, $limit);
        $offset = max(0, $offset);
        $like   = '%' . $q . '%';
        $stmt = $this->db->prepare(
            "SELECT id, username, email, role, created_at FROM users
             WHERE username LIKE ? OR email LIKE ?
             ORDER BY created_at DESC LIMIT $limit OFFSET $offset"
        );
        $stmt->execute([$like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function topPreferenceGenres(int $limit = 5): array {
        $limit = max(1, $limit);
        return $this->db->query(
            "SELECT genre, COUNT(*) AS nb FROM user_preferences
             GROUP BY genre ORDER BY nb DESC LIMIT $limit"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Supprime un utilisateur non-admin avec ses favoris et préférences. */
    public function deleteWithRelations(int $id): bool {
        try {
            $this->db->beginTransaction();
            $this->db->prepare("DELETE FROM favorites WHERE user_id = ?")->execute([$id]);
            $this->db->prepare("DELETE FROM user_preferences WHERE user_id = ?")->execute([$id]);
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
            $stmt->execute([$id]);
            $deleted = $stmt->rowCount() > 0;
            $this->db->commit();
            return $deleted;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log('UserDAO::deleteWithRelations ' . $e->getMessage());
            return false;
        }
    }
}