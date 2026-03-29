<?php
require_once __DIR__ . '/../config/database.php';

class Program {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all programs with their department name.
     */
    public function getAll(): array {
        $stmt = $this->db->query(
            "SELECT p.*, d.name AS department_name
             FROM programs p
             LEFT JOIN departments d ON d.id = p.department_id
             ORDER BY d.name ASC, p.name ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Get a single program by ID.
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM programs WHERE id = ?");
        $stmt->execute([$id]);
        $prog = $stmt->fetch();
        return $prog ?: null;
    }

    /**
     * Get programs belonging to a specific department.
     */
    public function getByDepartment(int $deptId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM programs WHERE department_id = ? ORDER BY name ASC"
        );
        $stmt->execute([$deptId]);
        return $stmt->fetchAll();
    }

    /**
     * Create a new program.
     */
    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO programs (department_id, code, name) VALUES (?, ?, ?)"
        );
        $stmt->execute([$data['department_id'], $data['code'], $data['name']]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update an existing program.
     */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE programs SET department_id = ?, code = ?, name = ? WHERE id = ?"
        );
        return $stmt->execute([$data['department_id'], $data['code'], $data['name'], $id]);
    }

    /**
     * Delete a program by ID.
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM programs WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Get only active programs.
     */
    public function getActive(): array {
        $stmt = $this->db->query(
            "SELECT p.*, d.name AS department_name
             FROM programs p
             LEFT JOIN departments d ON d.id = p.department_id
             WHERE p.status = 1
             ORDER BY d.name ASC, p.name ASC"
        );
        return $stmt->fetchAll();
    }
}
