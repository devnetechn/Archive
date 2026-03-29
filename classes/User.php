<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all users ordered by creation date descending.
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Get a single user by ID.
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Create a new user. Returns the new user ID or throws on failure.
     */
    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO users (email, password, first_name, last_name, role, status)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['first_name'],
            $data['last_name'],
            $data['role'] ?? ROLE_STUDENT,
            $data['status'] ?? 1,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update an existing user. Password is only changed when provided.
     */
    public function update(int $id, array $data): bool {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare(
                "UPDATE users SET email = ?, first_name = ?, last_name = ?, role = ?, password = ?
                 WHERE id = ?"
            );
            return $stmt->execute([
                $data['email'],
                $data['first_name'],
                $data['last_name'],
                $data['role'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $id,
            ]);
        }

        $stmt = $this->db->prepare(
            "UPDATE users SET email = ?, first_name = ?, last_name = ?, role = ?
             WHERE id = ?"
        );
        return $stmt->execute([
            $data['email'],
            $data['first_name'],
            $data['last_name'],
            $data['role'],
            $id,
        ]);
    }

    /**
     * Toggle user active/inactive status.
     */
    public function toggleStatus(int $id): bool {
        $stmt = $this->db->prepare("UPDATE users SET status = NOT status WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Count users grouped by role.
     * Returns associative array: ['admin' => n, 'faculty' => n, 'student' => n]
     */
    public function countByRole(): array {
        $stmt = $this->db->query("SELECT role, COUNT(*) as total FROM users GROUP BY role");
        $rows = $stmt->fetchAll();
        $counts = [];
        foreach ($rows as $row) {
            $counts[$row['role']] = (int) $row['total'];
        }
        return $counts;
    }

    /**
     * Get all users with the faculty role.
     */
    public function getFaculty(): array {
        $stmt = $this->db->prepare(
            "SELECT id, first_name, last_name, email FROM users WHERE role = ? AND status = 1 ORDER BY last_name, first_name"
        );
        $stmt->execute([ROLE_FACULTY]);
        return $stmt->fetchAll();
    }
}
