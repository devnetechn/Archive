<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../classes/Project.php';
require_once __DIR__ . '/../classes/SimilarityChecker.php';
require_once __DIR__ . '/../classes/ActivityLog.php';

$projectModel = new Project();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$project = $projectModel->getById($id);

if (!$project) {
    set_flash('danger', 'Project not found.');
    header('Location: ' . BASE_URL . 'admin/projects.php');
    exit;
}

// Handle status update (admin can approve/reject/revision)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    if (in_array($action, ['approved', 'rejected', 'revision'])) {
        $projectModel->updateStatus($id, $action, in_array($action, ['rejected', 'revision']) ? $reason : null);
        ActivityLog::log(current_user_id(), 'project_' . $action, "Project #$id: " . $project['title'] . ' (by Admin)');
        set_flash('success', 'Project status updated to: ' . ucfirst($action));
        header('Location: ' . BASE_URL . 'admin/project-detail.php?id=' . $id);
        exit;
    }

    if ($action === 'delete') {
        $projectModel->delete($id);
        ActivityLog::log(current_user_id(), 'project_deleted', "Deleted project #$id: " . $project['title']);
        set_flash('success', 'Project deleted successfully.');
        header('Location: ' . BASE_URL . 'admin/projects.php');
        exit;
    }
}

$members = $projectModel->getMembers($id);
$checker = new SimilarityChecker();
$simResults = $checker->getStoredResults($id);

$pageTitle = 'Project Detail';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1"><i class="bi bi-folder2-open me-2"></i>Project Detail</h4>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Review and manage project submission</p>
    </div>
    <a href="<?= BASE_URL ?>admin/projects.php" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Projects
    </a>
</div>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Project Info Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="fw-bold mb-0" style="max-width: 80%;"><?= htmlspecialchars($project['title']) ?></h5>
                    <span class="badge badge-<?= $project['status'] ?>" style="font-size: 0.85rem;"><?= ucfirst($project['status']) ?></span>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-person text-muted me-2"></i>
                            <div>
                                <small class="text-muted d-block">Submitted By</small>
                                <span class="fw-medium"><?= htmlspecialchars($project['submitter_first'] . ' ' . $project['submitter_last']) ?></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-building text-muted me-2"></i>
                            <div>
                                <small class="text-muted d-block">Department</small>
                                <span class="fw-medium"><?= htmlspecialchars($project['department_name'] ?? 'N/A') ?></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-journal-text text-muted me-2"></i>
                            <div>
                                <small class="text-muted d-block">Program</small>
                                <span class="fw-medium"><?= htmlspecialchars($project['program_name'] ?? 'N/A') ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-calendar text-muted me-2"></i>
                            <div>
                                <small class="text-muted d-block">Academic Year</small>
                                <span class="fw-medium"><?= htmlspecialchars($project['academic_year'] ?? 'N/A') ?></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-clock text-muted me-2"></i>
                            <div>
                                <small class="text-muted d-block">Semester</small>
                                <span class="fw-medium"><?= htmlspecialchars($project['semester'] ?? 'N/A') ?></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-workspace text-muted me-2"></i>
                            <div>
                                <small class="text-muted d-block">Adviser</small>
                                <span class="fw-medium"><?= htmlspecialchars(($project['adviser_first'] ?? '') . ' ' . ($project['adviser_last'] ?? 'N/A')) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <h6 class="fw-semibold mb-2">Abstract</h6>
                <p style="line-height: 1.7; color: #475569;"><?= nl2br(htmlspecialchars($project['abstract'])) ?></p>

                <?php if ($project['keywords']): ?>
                    <h6 class="fw-semibold mb-2">Keywords</h6>
                    <div class="mb-3">
                        <?php foreach (explode(',', $project['keywords']) as $kw): ?>
                            <span class="badge bg-light text-dark border me-1 mb-1" style="font-size: 0.8rem;"><?= htmlspecialchars(trim($kw)) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($project['pdf_file']): ?>
                    <a href="<?= BASE_URL ?>archive/download.php?id=<?= $project['id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-file-pdf me-1"></i>Download PDF
                    </a>
                <?php endif; ?>

                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-clock me-1"></i>Submitted on <?= date('F d, Y \a\t g:i A', strtotime($project['created_at'])) ?>
                        &nbsp;&middot;&nbsp;
                        <i class="bi bi-download me-1"></i><?= (int)$project['download_count'] ?> downloads
                    </small>
                </div>
            </div>
        </div>

        <?php if ($project['rejection_reason']): ?>
        <div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #ef4444 !important;">
            <div class="card-body">
                <h6 class="fw-semibold text-danger mb-2"><i class="bi bi-exclamation-triangle me-1"></i>Rejection / Revision Reason</h6>
                <p class="mb-0"><?= nl2br(htmlspecialchars($project['rejection_reason'])) ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Group Members -->
        <?php if (!empty($members)): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-people me-1"></i>Group Members</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th style="padding-left: 1.25rem;">Name</th><th>Student ID</th><th>Role</th></tr></thead>
                    <tbody>
                    <?php foreach ($members as $m): ?>
                        <tr>
                            <td style="padding-left: 1.25rem;"><?= htmlspecialchars($m['full_name']) ?></td>
                            <td><?= htmlspecialchars($m['student_id'] ?? '') ?></td>
                            <td><span class="badge bg-light text-dark"><?= htmlspecialchars($m['role']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Similarity Results -->
        <?php if (!empty($simResults)): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-diagram-3 me-1"></i>Similarity Results</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th style="padding-left: 1.25rem;">Similar Project</th><th class="text-center">Title</th><th class="text-center">Abstract</th><th>Overall</th></tr></thead>
                    <tbody>
                    <?php foreach ($simResults as $r):
                        $cls = $r['overall_score'] >= 70 ? 'similarity-high' : ($r['overall_score'] >= 40 ? 'similarity-medium' : 'similarity-low');
                    ?>
                        <tr>
                            <td style="padding-left: 1.25rem;"><?= htmlspecialchars($r['compared_title']) ?></td>
                            <td class="text-center"><?= $r['title_score'] ?>%</td>
                            <td class="text-center"><?= $r['abstract_score'] ?>%</td>
                            <td style="min-width: 120px;">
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

    <!-- Sidebar: Actions -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-gear me-1"></i>Update Status</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?= csrf_field() ?>

                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" name="action" value="approved" class="btn btn-success btn-sm py-2"
                                <?= $project['status'] === 'approved' ? 'disabled' : '' ?>>
                            <i class="bi bi-check-circle me-1"></i>Approve Project
                        </button>
                        <button type="submit" name="action" value="revision" class="btn btn-warning btn-sm py-2 text-dark">
                            <i class="bi bi-arrow-repeat me-1"></i>Request Revision
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-size: 0.85rem;">Reason <small class="text-muted">(required for reject/revision)</small></label>
                        <textarea class="form-control" name="reason" rows="3" placeholder="Provide feedback or reason..."
                                  style="font-size: 0.85rem;"></textarea>
                    </div>

                    <button type="submit" name="action" value="rejected" class="btn btn-outline-danger btn-sm w-100 py-2"
                            onclick="return this.form.reason.value.trim() ? true : (alert('Please provide a reason.'), false)">
                        <i class="bi bi-x-circle me-1"></i>Reject Project
                    </button>
                </form>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="card border-0 shadow-sm" style="border: 1px solid rgba(239,68,68,0.2) !important;">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-semibold text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Danger Zone</h6>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3" style="font-size: 0.8rem;">Permanently delete this project. This action cannot be undone.</p>
                <form method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this project?');">
                    <?= csrf_field() ?>
                    <button type="submit" name="action" value="delete" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-trash me-1"></i>Delete Project
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
