<?php
require_once __DIR__ . '/../config/database.php';

class Project {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("
            INSERT INTO projects (title, abstract, keywords, department_id, program_id,
                academic_year, semester, pdf_file, submitted_by, adviser_id, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([
            $data['title'],
            $data['abstract'],
            $data['keywords'] ?? null,
            $data['department_id'] ?: null,
            $data['program_id'] ?: null,
            $data['academic_year'] ?? null,
            $data['semester'] ?? null,
            $data['pdf_file'] ?? null,
            $data['submitted_by'],
            $data['adviser_id'] ?: null
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function addMembers(int $projectId, array $members): void {
        $stmt = $this->db->prepare("INSERT INTO project_members (project_id, full_name, student_id, role) VALUES (?, ?, ?, ?)");
        foreach ($members as $member) {
            if (!empty($member['full_name'])) {
                $stmt->execute([
                    $projectId,
                    $member['full_name'],
                    $member['student_id'] ?? null,
                    $member['role'] ?? 'Member'
                ]);
            }
        }
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT p.*,
                   d.name AS department_name, d.code AS department_code,
                   pr.name AS program_name, pr.code AS program_code,
                   u.first_name AS submitter_first, u.last_name AS submitter_last,
                   a.first_name AS adviser_first, a.last_name AS adviser_last
            FROM projects p
            LEFT JOIN departments d ON p.department_id = d.id
            LEFT JOIN programs pr ON p.program_id = pr.id
            LEFT JOIN users u ON p.submitted_by = u.id
            LEFT JOIN users a ON p.adviser_id = a.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getMembers(int $projectId): array {
        $stmt = $this->db->prepare("SELECT * FROM project_members WHERE project_id = ? ORDER BY id");
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    public function getPanels(int $projectId): array {
        $stmt = $this->db->prepare("
            SELECT pp.*, u.first_name, u.last_name
            FROM project_panels pp
            JOIN users u ON pp.faculty_id = u.id
            WHERE pp.project_id = ?
        ");
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT p.*, d.name AS department_name, pr.name AS program_name
            FROM projects p
            LEFT JOIN departments d ON p.department_id = d.id
            LEFT JOIN programs pr ON p.program_id = pr.id
            WHERE p.submitted_by = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getByAdviser(int $adviserId): array {
        $stmt = $this->db->prepare("
            SELECT p.*, d.name AS department_name, pr.name AS program_name,
                   u.first_name AS submitter_first, u.last_name AS submitter_last
            FROM projects p
            LEFT JOIN departments d ON p.department_id = d.id
            LEFT JOIN programs pr ON p.program_id = pr.id
            LEFT JOIN users u ON p.submitted_by = u.id
            WHERE p.adviser_id = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$adviserId]);
        return $stmt->fetchAll();
    }

    public function getAll(array $filters = []): array {
        $sql = "
            SELECT p.*, d.name AS department_name, pr.name AS program_name,
                   u.first_name AS submitter_first, u.last_name AS submitter_last
            FROM projects p
            LEFT JOIN departments d ON p.department_id = d.id
            LEFT JOIN programs pr ON p.program_id = pr.id
            LEFT JOIN users u ON p.submitted_by = u.id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($filters['department_id'])) {
            $sql .= " AND p.department_id = ?";
            $params[] = $filters['department_id'];
        }
        if (!empty($filters['program_id'])) {
            $sql .= " AND p.program_id = ?";
            $params[] = $filters['program_id'];
        }
        if (!empty($filters['academic_year'])) {
            $sql .= " AND p.academic_year = ?";
            $params[] = $filters['academic_year'];
        }
        if (!empty($filters['semester'])) {
            $sql .= " AND p.semester = ?";
            $params[] = $filters['semester'];
        }
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = ?";
            $params[] = $filters['status'];
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status, ?string $reason = null): bool {
        $stmt = $this->db->prepare("UPDATE projects SET status = ?, rejection_reason = ? WHERE id = ?");
        return $stmt->execute([$status, $reason, $id]);
    }

    public function incrementDownloads(int $id): void {
        $stmt = $this->db->prepare("UPDATE projects SET download_count = download_count + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function search(string $query, array $filters = []): array {
        $sql = "
            SELECT p.*, d.name AS department_name, pr.name AS program_name,
                   u.first_name AS submitter_first, u.last_name AS submitter_last,
                   MATCH(p.title, p.abstract, p.keywords) AGAINST (? IN NATURAL LANGUAGE MODE) AS relevance
            FROM projects p
            LEFT JOIN departments d ON p.department_id = d.id
            LEFT JOIN programs pr ON p.program_id = pr.id
            LEFT JOIN users u ON p.submitted_by = u.id
            WHERE p.status = 'approved'
        ";
        $params = [$query];

        if (!empty($query)) {
            $sql .= " AND MATCH(p.title, p.abstract, p.keywords) AGAINST (? IN NATURAL LANGUAGE MODE)";
            $params[] = $query;
        }

        if (!empty($filters['department_id'])) {
            $sql .= " AND p.department_id = ?";
            $params[] = $filters['department_id'];
        }
        if (!empty($filters['program_id'])) {
            $sql .= " AND p.program_id = ?";
            $params[] = $filters['program_id'];
        }
        if (!empty($filters['academic_year'])) {
            $sql .= " AND p.academic_year = ?";
            $params[] = $filters['academic_year'];
        }
        if (!empty($filters['semester'])) {
            $sql .= " AND p.semester = ?";
            $params[] = $filters['semester'];
        }

        $sql .= " ORDER BY relevance DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getApproved(): array {
        $stmt = $this->db->query("
            SELECT id, title, abstract, keywords FROM projects WHERE status = 'approved' ORDER BY id
        ");
        return $stmt->fetchAll();
    }

    public function countByDepartment(): array {
        $stmt = $this->db->query("
            SELECT d.name, COUNT(p.id) AS count
            FROM departments d
            LEFT JOIN projects p ON d.id = p.department_id
            GROUP BY d.id, d.name
            ORDER BY d.name
        ");
        return $stmt->fetchAll();
    }

    public function countByStatus(): array {
        $stmt = $this->db->query("
            SELECT status, COUNT(*) AS count FROM projects GROUP BY status
        ");
        return $stmt->fetchAll();
    }

    public function countByYear(): array {
        $stmt = $this->db->query("
            SELECT academic_year, COUNT(*) AS count FROM projects
            WHERE academic_year IS NOT NULL
            GROUP BY academic_year ORDER BY academic_year
        ");
        return $stmt->fetchAll();
    }

    public function getTotal(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    }

    public function getPendingCount(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM projects WHERE status = 'pending'")->fetchColumn();
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM projects WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
