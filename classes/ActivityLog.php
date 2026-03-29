<?php
require_once __DIR__ . '/../config/database.php';

class ActivityLog {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public static function log(int $userId, string $action, string $details = ''): void {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO activity_log (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $action, $details, $_SERVER['REMOTE_ADDR'] ?? '']);
    }

    public function getAll(int $limit = 100): array {
        $stmt = $this->db->prepare("
            SELECT al.*, u.first_name, u.last_name, u.email
            FROM activity_log al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getByUser(int $userId, int $limit = 50): array {
        $stmt = $this->db->prepare("
            SELECT * FROM activity_log
            WHERE user_id = ?
            ORDER BY created_at DESC LIMIT ?
        ");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }
}
