<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_STUDENT);

require_once __DIR__ . '/../classes/Dashboard.php';
require_once __DIR__ . '/../classes/Project.php';

$dashboard = new Dashboard();
$projectModel = new Project();
$stats = $dashboard->getStudentStats(current_user_id());
$myProjects = $projectModel->getByUser(current_user_id());

$pageTitle = 'Student Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-4">Welcome, <?= htmlspecialchars(current_user_name()) ?></h4>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-left-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Total Projects</div>
                        <div class="stat-value"><?= $stats['total_projects'] ?></div>
                    </div>
                    <div class="stat-icon text-primary"><i class="bi bi-folder"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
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
    <div class="col-md-3">
        <div class="card stat-card border-left-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Pending</div>
                        <div class="stat-value"><?= $stats['pending'] ?></div>
                    </div>
                    <div class="stat-icon text-warning"><i class="bi bi-clock"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-left-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Rejected</div>
                        <div class="stat-value"><?= $stats['rejected'] ?></div>
                    </div>
                    <div class="stat-icon text-danger"><i class="bi bi-x-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">My Projects</h5>
        <a href="<?= BASE_URL ?>student/submit-project.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Submit New
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($myProjects)): ?>
            <p class="text-muted text-center py-3">You haven't submitted any projects yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Title</th><th>Department</th><th>Status</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($myProjects as $p): ?>
                        <tr>
                            <td><a href="<?= BASE_URL ?>student/my-projects.php?view=<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a></td>
                            <td><?= htmlspecialchars($p['department_name'] ?? 'N/A') ?></td>
                            <td><span class="badge badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
