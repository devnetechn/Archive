<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_FACULTY);

require_once __DIR__ . '/../classes/Dashboard.php';
require_once __DIR__ . '/../classes/Project.php';

$dashboard = new Dashboard();
$stats = $dashboard->getFacultyStats(current_user_id());
$projectModel = new Project();
$recentProjects = $projectModel->getByAdviser(current_user_id());

$pageTitle = 'Faculty Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-4">Welcome, <?= htmlspecialchars(current_user_name()) ?></h4>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-left-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Total Advised</div>
                        <div class="stat-value"><?= $stats['total_advised'] ?></div>
                    </div>
                    <div class="stat-icon text-primary"><i class="bi bi-folder"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-left-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Pending Review</div>
                        <div class="stat-value"><?= $stats['pending_review'] ?></div>
                    </div>
                    <div class="stat-icon text-warning"><i class="bi bi-clock"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-left-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Approved</div>
                        <div class="stat-value"><?= $stats['approved'] ?></div>
                    </div>
                    <div class="stat-icon text-success"><i class="bi bi-check-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">My Advised Projects</h5></div>
    <div class="card-body">
        <?php if (empty($recentProjects)): ?>
            <p class="text-muted text-center py-3">No projects assigned yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table data-table">
                    <thead><tr><th>#</th><th>Title</th><th>Submitted By</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentProjects as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['title']) ?></td>
                            <td><?= htmlspecialchars($p['submitter_first'] . ' ' . $p['submitter_last']) ?></td>
                            <td><span class="badge badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>faculty/review.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Review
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
