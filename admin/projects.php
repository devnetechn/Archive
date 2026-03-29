<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();

$stmt = $db->query(
    "SELECT p.*, d.name AS department_name,
            CONCAT(u.first_name, ' ', u.last_name) AS submitted_by_name
     FROM projects p
     LEFT JOIN departments d ON d.id = p.department_id
     LEFT JOIN users u ON u.id = p.submitted_by
     ORDER BY p.created_at DESC"
);
$projects = $stmt->fetchAll();

$pageTitle = 'Manage Projects';
include __DIR__ . '/../includes/header.php';

$statusBadge = [
    'pending'  => 'warning',
    'approved' => 'success',
    'rejected' => 'danger',
    'revision' => 'primary',
];
?>

<h3 class="mb-4">Projects</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table id="projectsTable" class="table table-striped table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Submitted By</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['title']) ?></td>
                    <td><?= htmlspecialchars($p['submitted_by_name']) ?></td>
                    <td><?= htmlspecialchars($p['department_name'] ?? '-') ?></td>
                    <td>
                        <span class="badge bg-<?= $statusBadge[$p['status']] ?? 'secondary' ?>">
                            <?= htmlspecialchars(ucfirst($p['status'])) ?>
                        </span>
                    </td>
                    <td><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>admin/project-detail.php?id=<?= (int) $p['id'] ?>"
                           class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#projectsTable').DataTable({ order: [[4, 'desc']] });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
