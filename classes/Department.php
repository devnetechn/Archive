<?php
require_once __DIR__ . '/../config/database.php';

class Department {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all departments with their program count.
     */
    public function getAll(): array {
        $stmt = $this->db->query(
            "SELECT d.*, COUNT(p.id) AS program_count
             FROM departments d
             LEFT JOIN programs p ON p.department_id = d.id
             GROUP BY d.id
             ORDER BY d.name ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Get a single department by ID.
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM departments WHERE id = ?");
        $stmt->execute([$id]);
        $dept = $stmt->fetch();
        return $dept ?: null;
    }

    /**
     * Create a new department.
     */
    public function create(array $data): int {
        $stmt = $this->db->prepare("INSERT INTO departments (code, name) VALUES (?, ?)");
        $stmt->execute([$data['code'], $data['name']]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update an existing department.
     */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE departments SET code = ?, name = ? WHERE id = ?");
        return $stmt->execute([$data['code'], $data['name'], $id]);
    }

    /**
     * Delete a department by ID.
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM departments WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Get only active departments.
     */
    public function getActive(): array {
        $stmt = $this->db->query("SELECT * FROM departments WHERE status = 1 ORDER BY name ASC");
        return $stmt->fetchAll();
    }
}
