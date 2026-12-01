<?php
class PreferenceDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getGenres(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT genre FROM user_preferences WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function hasPreferences(int $userId): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM user_preferences WHERE user_id = ?");
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Remplace toutes les préférences de l'utilisateur (transaction) */
    public function replaceGenres(int $userId, array $genres): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare("DELETE FROM user_preferences WHERE user_id = ?")
                     ->execute([$userId]);

            $insert = $this->db->prepare(
                "INSERT INTO user_preferences (user_id, genre) VALUES (?, ?)"
            );
            foreach ($genres as $genre) {
                $insert->execute([$userId, $genre]);
            }
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}