<?php
class AiRequestDAO
{
    private $db;
    public function __construct() { $this->db = Database::getInstance(); }

    public function add(int $userId, string $query): void
    {
        $stmt = $this->db->prepare("INSERT INTO ai_requests (user_id, query_text) VALUES (?, ?)");
        $stmt->execute([$userId, mb_substr($query, 0, 300)]);
    }

    public function countSince(int $userId, int $minutes): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM ai_requests
             WHERE user_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL ? MINUTE)"
        );
        $stmt->execute([$userId, $minutes]);
        return (int) $stmt->fetchColumn();
    }
}