<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_FACULTY);

require_once __DIR__ . '/../classes/Project.php';
require_once __DIR__ . '/../classes/SimilarityChecker.php';
require_once __DIR__ . '/../classes/ActivityLog.php';

$projectModel = new Project();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$project = $projectModel->getById($id);

if (!$project) {
    set_flash('danger', 'Project not found.');
    header('Location: ' . BASE_URL . 'faculty/projects.php');
    exit;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    if (in_array($action, ['approved', 'rejected', 'revision'])) {
        $projectModel->updateStatus($id, $action, in_array($action, ['rejected', 'revision']) ? $reason : null);
        ActivityLog::log(current_user_id(), 'project_' . $action, "Project #$id: " . $project['title']);
        set_flash('success', 'Project status updated to: ' . ucfirst($action));
        header('Location: ' . BASE_URL . 'faculty/review.php?id=' . $id);
        exit;
    }
}

$members = $projectModel->getMembers($id);
$checker = new SimilarityChecker();
$simResults = $checker->getStoredResults($id);

$pageTitle = 'Review Project';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-clipboard-check me-2"></i>Review Project</h4>
    <a href="<?= BASE_URL ?>faculty/projects.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h5><?= htmlspecialchars($project['title']) ?></h5>
                    <span class="badge badge-<?= $project['status'] ?> fs-6"><?= ucfirst($project['status']) ?></span>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Submitted By:</strong> <?= htmlspecialchars($project['submitter_first'] . ' ' . $project['submitter_last']) ?></p>
                        <p><strong>Department:</strong> <?= htmlspecialchars($project['department_name'] ?? 'N/A') ?></p>
                        <p><strong>Program:</strong> <?= htmlspecialchars($project['program_name'] ?? 'N/A') ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Academic Year:</strong> <?= htmlspecialchars($project['academic_year'] ?? 'N/A') ?></p>
                        <p><strong>Semester:</strong> <?= htmlspecialchars($project['semester'] ?? 'N/A') ?></p>
                        <p><strong>Submitted:</strong> <?= date('F d, Y', strtotime($project['created_at'])) ?></p>
                    </div>
                </div>

                <hr>
                <h6>Abstract</h6>
                <p><?= nl2br(htmlspecialchars($project['abstract'])) ?></p>

                <?php if ($project['keywords']): ?>
                    <p><strong>Keywords:</strong>
                        <?php foreach (explode(',', $project['keywords']) as $kw): ?>
                            <span class="badge bg-secondary me-1"><?= htmlspecialchars(trim($kw)) ?></span>
                        <?php endforeach; ?>
                    </p>
                <?php endif; ?>

                <?php if ($project['pdf_file']): ?>
                    <a href="<?= BASE_URL ?>archive/download.php?id=<?= $project['id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-download me-1"></i>Download PDF
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($members)): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0">Group Members</h6></div>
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

        <?php if (!empty($simResults)): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0">Similarity Results</h6></div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead><tr><th>Similar Project</th><th>Title</th><th>Abstract</th><th>Overall</th></tr></thead>
                    <tbody>
                    <?php foreach ($simResults as $r):
                        $cls = $r['overall_score'] >= 70 ? 'similarity-high' : ($r['overall_score'] >= 40 ? 'similarity-medium' : 'similarity-low');
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($r['compared_title']) ?></td>
                            <td><?= $r['title_score'] ?>%</td>
                            <td><?= $r['abstract_score'] ?>%</td>
                            <td>
                                <div class="similarity-bar">
                                    <div class="progress-bar <?= $cls ?>" style="width:<?= $r['overall_score'] ?>%"><?= $r['overall_score'] ?>%</div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Update Status</h6></div>
            <div class="card-body">
                <form method="POST">
                    <?= csrf_field() ?>

                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" name="action" value="approved" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>Approve
                        </button>
                        <button type="submit" name="action" value="revision" class="btn btn-info text-white">
                            <i class="bi bi-arrow-repeat me-1"></i>Request Revision
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rejection Reason</label>
                        <textarea class="form-control" name="reason" rows="3" placeholder="Required when rejecting..."></textarea>
                    </div>

                    <button type="submit" name="action" value="rejected" class="btn btn-danger w-100"
                            onclick="return this.form.reason.value.trim() ? true : (alert('Please provide a rejection reason.'), false)">
                        <i class="bi bi-x-lg me-1"></i>Reject
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
