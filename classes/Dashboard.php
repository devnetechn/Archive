<?php
require_once __DIR__ . '/../config/database.php';

class Dashboard {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getTotalUsers(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    public function getTotalProjects(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    }

    public function getTotalDepartments(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM departments WHERE status = 1")->fetchColumn();
    }

    public function getPendingProjects(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM projects WHERE status = 'pending'")->fetchColumn();
    }

    public function getApprovedProjects(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM projects WHERE status = 'approved'")->fetchColumn();
    }

    public function getProjectsByDepartment(): array {
        $stmt = $this->db->query("
            SELECT d.code AS label, COUNT(p.id) AS value
            FROM departments d
            LEFT JOIN projects p ON d.id = p.department_id
            WHERE d.status = 1
            GROUP BY d.id, d.code
            ORDER BY d.code
        ");
        return $stmt->fetchAll();
    }

    public function getProjectsByStatus(): array {
        $stmt = $this->db->query("
            SELECT status AS label, COUNT(*) AS value
            FROM projects GROUP BY status
        ");
        return $stmt->fetchAll();
    }

    public function getProjectsByYear(): array {
        $stmt = $this->db->query("
            SELECT COALESCE(academic_year, 'N/A') AS label, COUNT(*) AS value
            FROM projects GROUP BY academic_year ORDER BY academic_year
        ");
        return $stmt->fetchAll();
    }

    public function getRecentProjects(int $limit = 5): array {
        $stmt = $this->db->prepare("
            SELECT p.title, p.status, p.created_at,
                   u.first_name, u.last_name
            FROM projects p
            LEFT JOIN users u ON p.submitted_by = u.id
            ORDER BY p.created_at DESC LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getRecentActivity(int $limit = 10): array {
        $stmt = $this->db->prepare("
            SELECT al.*, u.first_name, u.last_name
            FROM activity_log al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getTotalDownloads(): int {
        return (int)$this->db->query("SELECT COALESCE(SUM(download_count), 0) FROM projects")->fetchColumn();
    }

    public function getStudentStats(int $userId): array {
        $db = $this->db;
        $stats = [];

        $stmt = $db->prepare("SELECT COUNT(*) FROM projects WHERE submitted_by = ?");
        $stmt->execute([$userId]);
        $stats['total_projects'] = (int)$stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM projects WHERE submitted_by = ? AND status = 'approved'");
        $stmt->execute([$userId]);
        $stats['approved'] = (int)$stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM projects WHERE submitted_by = ? AND status = 'pending'");
        $stmt->execute([$userId]);
        $stats['pending'] = (int)$stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM projects WHERE submitted_by = ? AND status = 'rejected'");
        $stmt->execute([$userId]);
        $stats['rejected'] = (int)$stmt->fetchColumn();

        return $stats;
    }

    public function getFacultyStats(int $facultyId): array {
        $stats = [];

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM projects WHERE adviser_id = ?");
        $stmt->execute([$facultyId]);
        $stats['total_advised'] = (int)$stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM projects WHERE adviser_id = ? AND status = 'pending'");
        $stmt->execute([$facultyId]);
        $stats['pending_review'] = (int)$stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM projects WHERE adviser_id = ? AND status = 'approved'");
        $stmt->execute([$facultyId]);
        $stats['approved'] = (int)$stmt->fetchColumn();

        return $stats;
    }

    public function getTotalFaculty(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM users WHERE role = 'faculty' AND status = 1")->fetchColumn();
    }

    public function getTotalStudents(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM users WHERE role = 'student' AND status = 1")->fetchColumn();
    }

    public function getRejectedProjects(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM projects WHERE status = 'rejected'")->fetchColumn();
    }

    public function getMonthlySubmissions(int $months = 6): array {
        $stmt = $this->db->prepare("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS month,
                   DATE_FORMAT(created_at, '%b %Y') AS label,
                   COUNT(*) AS total,
                   SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved,
                   SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                   SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected
            FROM projects
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
            GROUP BY month, label
            ORDER BY month ASC
        ");
        $stmt->execute([$months]);
        return $stmt->fetchAll();
    }

    public function getTopDepartments(int $limit = 5): array {
        $stmt = $this->db->prepare("
            SELECT d.name, d.code, COUNT(p.id) AS total,
                   SUM(CASE WHEN p.status = 'approved' THEN 1 ELSE 0 END) AS approved
            FROM departments d
            LEFT JOIN projects p ON d.id = p.department_id
            WHERE d.status = 1
            GROUP BY d.id, d.name, d.code
            ORDER BY total DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getProjectsBySemester(): array {
        $stmt = $this->db->query("
            SELECT COALESCE(semester, 'N/A') AS label, COUNT(*) AS value
            FROM projects GROUP BY semester ORDER BY FIELD(semester, '1st', '2nd', 'Summer')
        ");
        return $stmt->fetchAll();
    }
}
