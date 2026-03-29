<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_FACULTY);

require_once __DIR__ . '/../classes/Project.php';

$projectModel = new Project();
$projects = $projectModel->getByAdviser(current_user_id());

$pageTitle = 'My Projects';
include __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-4"><i class="bi bi-folder-check me-2"></i>My Projects</h4>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (empty($projects)): ?>
            <p class="text-muted text-center py-3">No projects assigned.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr><th>#</th><th>Title</th><th>Submitted By</th><th>Department</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($projects as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['title']) ?></td>
                            <td><?= htmlspecialchars($p['submitter_first'] . ' ' . $p['submitter_last']) ?></td>
                            <td><?= htmlspecialchars($p['department_name'] ?? 'N/A') ?></td>
                            <td><span class="badge badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>faculty/review.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Review
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
