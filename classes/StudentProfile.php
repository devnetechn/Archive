<?php
require_once __DIR__ . '/../config/database.php';

class StudentProfile {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByUserId(int $userId): ?array {
        $stmt = $this->db->prepare("
            SELECT sp.*, u.first_name, u.last_name, u.email, u.photo,
                   d.name AS department_name, d.code AS department_code,
                   p.name AS program_name, p.code AS program_code
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            LEFT JOIN departments d ON sp.department_id = d.id
            LEFT JOIN programs p ON sp.program_id = p.id
            WHERE sp.user_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    public function update(int $userId, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE student_profiles SET
                student_id = ?,
                department_id = ?,
                program_id = ?,
                year_level = ?,
                section = ?,
                contact_number = ?,
                address = ?
            WHERE user_id = ?
        ");
        return $stmt->execute([
            $data['student_id'] ?? null,
            $data['department_id'] ?: null,
            $data['program_id'] ?: null,
            $data['year_level'] ?: null,
            $data['section'] ?? null,
            $data['contact_number'] ?? null,
            $data['address'] ?? null,
            $userId
        ]);
    }

    public function updateUserInfo(int $userId, array $data): bool {
        $stmt = $this->db->prepare("UPDATE users SET first_name = ?, last_name = ? WHERE id = ?");
        return $stmt->execute([$data['first_name'], $data['last_name'], $userId]);
    }

    public function updatePhoto(int $userId, string $filename): bool {
        $stmt = $this->db->prepare("UPDATE users SET photo = ? WHERE id = ?");
        $result = $stmt->execute([$filename, $userId]);
        if ($result) {
            $_SESSION['user_photo'] = $filename;
        }
        return $result;
    }

    public function getAll(): array {
        $stmt = $this->db->query("
            SELECT sp.*, u.first_name, u.last_name, u.email, u.photo, u.status,
                   d.name AS department_name, p.name AS program_name
            FROM student_profiles sp
            JOIN users u ON sp.user_id = u.id
            LEFT JOIN departments d ON sp.department_id = d.id
            LEFT JOIN programs p ON sp.program_id = p.id
            ORDER BY u.last_name, u.first_name
        ");
        return $stmt->fetchAll();
    }

    public function ensureProfileExists(int $userId): void {
        $stmt = $this->db->prepare("SELECT id FROM student_profiles WHERE user_id = ?");
        $stmt->execute([$userId]);
        if (!$stmt->fetch()) {
            $stmt = $this->db->prepare("INSERT INTO student_profiles (user_id) VALUES (?)");
            $stmt->execute([$userId]);
        }
    }
}
