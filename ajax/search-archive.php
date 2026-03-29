<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Project.php';

$projectModel = new Project();

$query = trim($_GET['q'] ?? '');
$filters = [
    'department_id' => $_GET['department_id'] ?? '',
    'program_id' => $_GET['program_id'] ?? '',
    'academic_year' => $_GET['academic_year'] ?? '',
    'semester' => $_GET['semester'] ?? ''
];

if (!empty($query)) {
    $projects = $projectModel->search($query, $filters);
} else {
    $filters['status'] = 'approved';
    $projects = $projectModel->getAll($filters);
}

if (empty($projects)):
?>
    <p class="text-muted text-center py-4">No projects found matching your criteria.</p>
<?php else: ?>
    <p class="text-muted mb-3"><?= count($projects) ?> project(s) found</p>
    <div class="row">
    <?php foreach ($projects as $p): ?>
        <div class="col-md-6 mb-3">
            <div class="card project-card h-100">
                <div class="card-body">
                    <h6 class="card-title">
                        <a href="<?= BASE_URL ?>archive/view.php?id=<?= $p['id'] ?>" class="text-decoration-none">
                            <?= htmlspecialchars($p['title']) ?>
                        </a>
                    </h6>
                    <p class="card-text text-muted small">
                        <?= htmlspecialchars(substr($p['abstract'], 0, 150)) ?>...
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-building me-1"></i><?= htmlspecialchars($p['department_name'] ?? 'N/A') ?>
                            &bull; <?= htmlspecialchars($p['academic_year'] ?? '') ?>
                        </small>
                        <a href="<?= BASE_URL ?>archive/view.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
