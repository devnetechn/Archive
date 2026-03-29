<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Project.php';

$projectModel = new Project();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$project = $projectModel->getById($id);

if (!$project || $project['status'] !== 'approved') {
    header('Location: ' . BASE_URL . 'archive/index.php');
    exit;
}

$members = $projectModel->getMembers($id);
$isLoggedIn = is_logged_in();
$pageTitle = $project['title'];

if ($isLoggedIn) {
    include __DIR__ . '/../includes/header.php';
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>archive/index.php"><i class="bi bi-mortarboard-fill me-2"></i>Capstone Archive</a>
            <a href="<?= BASE_URL ?>login.php" class="btn btn-outline-light btn-sm">Login</a>
        </div>
    </nav>
    <div class="container py-4">
<?php } ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-file-earmark-text me-2"></i>Project Details</h4>
    <a href="<?= BASE_URL ?>archive/index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Archive
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h4 class="mb-3"><?= htmlspecialchars($project['title']) ?></h4>

        <div class="row mb-3">
            <div class="col-md-6">
                <p><strong>Department:</strong> <?= htmlspecialchars($project['department_name'] ?? 'N/A') ?></p>
                <p><strong>Program:</strong> <?= htmlspecialchars($project['program_name'] ?? 'N/A') ?></p>
                <p><strong>Adviser:</strong> <?= $project['adviser_first'] ? htmlspecialchars($project['adviser_first'] . ' ' . $project['adviser_last']) : 'N/A' ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Academic Year:</strong> <?= htmlspecialchars($project['academic_year'] ?? 'N/A') ?></p>
                <p><strong>Semester:</strong> <?= htmlspecialchars($project['semester'] ?? 'N/A') ?></p>
                <p><strong>Downloads:</strong> <?= $project['download_count'] ?></p>
            </div>
        </div>

        <hr>

        <h5>Abstract</h5>
        <p class="mb-4"><?= nl2br(htmlspecialchars($project['abstract'])) ?></p>

        <?php if ($project['keywords']): ?>
            <p><strong>Keywords:</strong>
                <?php foreach (explode(',', $project['keywords']) as $kw): ?>
                    <span class="badge bg-secondary me-1"><?= htmlspecialchars(trim($kw)) ?></span>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>

        <?php if ($project['pdf_file']): ?>
            <a href="<?= BASE_URL ?>archive/download.php?id=<?= $project['id'] ?>" class="btn btn-primary mt-3">
                <i class="bi bi-download me-1"></i>Download PDF
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($members)): ?>
<div class="card shadow-sm mb-4">
    <div class="card-header"><h5 class="mb-0">Group Members</h5></div>
    <div class="card-body">
        <table class="table table-sm">
            <thead><tr><th>Name</th><th>Student ID</th><th>Role</th></tr></thead>
            <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= htmlspecialchars($m['full_name']) ?></td>
                    <td><?= htmlspecialchars($m['student_id'] ?? '') ?></td>
                    <td><?= htmlspecialchars($m['role']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php if ($isLoggedIn): ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
<?php else: ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php endif; ?>
