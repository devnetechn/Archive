<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_STUDENT);

require_once __DIR__ . '/../classes/Project.php';
require_once __DIR__ . '/../classes/SimilarityChecker.php';
require_once __DIR__ . '/../classes/FileHandler.php';

$projectModel = new Project();
$viewId = isset($_GET['view']) ? (int)$_GET['view'] : 0;

$pageTitle = 'My Projects';
include __DIR__ . '/../includes/header.php';

if ($viewId > 0):
    $project = $projectModel->getById($viewId);
    if (!$project || $project['submitted_by'] != current_user_id()):
        echo '<div class="alert alert-danger">Project not found.</div>';
    else:
        $members = $projectModel->getMembers($viewId);
        $checker = new SimilarityChecker();
        $simResults = $checker->getStoredResults($viewId);
?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-folder2-open me-2"></i>Project Details</h4>
        <a href="<?= BASE_URL ?>student/my-projects.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <h5><?= htmlspecialchars($project['title']) ?></h5>
                <span class="badge badge-<?= $project['status'] ?> fs-6"><?= ucfirst($project['status']) ?></span>
            </div>

            <?php if ($project['status'] === 'rejected' && $project['rejection_reason']): ?>
                <div class="alert alert-danger">
                    <strong>Rejection Reason:</strong> <?= htmlspecialchars($project['rejection_reason']) ?>
                </div>
            <?php endif; ?>

            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Department:</strong> <?= htmlspecialchars($project['department_name'] ?? 'N/A') ?></p>
                    <p><strong>Program:</strong> <?= htmlspecialchars($project['program_name'] ?? 'N/A') ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Academic Year:</strong> <?= htmlspecialchars($project['academic_year'] ?? 'N/A') ?></p>
                    <p><strong>Semester:</strong> <?= htmlspecialchars($project['semester'] ?? 'N/A') ?></p>
                </div>
            </div>

            <p><strong>Adviser:</strong> <?= $project['adviser_first'] ? htmlspecialchars($project['adviser_first'] . ' ' . $project['adviser_last']) : 'N/A' ?></p>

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
                <p><strong>PDF:</strong>
                    <a href="<?= BASE_URL ?>archive/download.php?id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-download me-1"></i>Download PDF
                    </a>
                </p>
            <?php endif; ?>

            <p><strong>Submitted:</strong> <?= date('F d, Y h:i A', strtotime($project['created_at'])) ?></p>
        </div>
    </div>

    <!-- Group Members -->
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

    <!-- Similarity Results -->
    <?php if (!empty($simResults)): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h5 class="mb-0">Similarity Results</h5></div>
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
                                <div class="progress-bar <?= $cls ?>" style="width:<?= $r['overall_score'] ?>%">
                                    <?= $r['overall_score'] ?>%
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

<?php endif; else: ?>
    <h4 class="mb-4"><i class="bi bi-folder2-open me-2"></i>My Projects</h4>

    <?php $projects = $projectModel->getByUser(current_user_id()); ?>
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Projects List</h5>
            <a href="<?= BASE_URL ?>student/submit-project.php" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Submit New
            </a>
        </div>
        <div class="card-body">
            <?php if (empty($projects)): ?>
                <p class="text-muted text-center py-3">No projects submitted yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table data-table">
                        <thead>
                            <tr><th>#</th><th>Title</th><th>Department</th><th>Status</th><th>Date</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($projects as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['title']) ?></td>
                                <td><?= htmlspecialchars($p['department_name'] ?? 'N/A') ?></td>
                                <td><span class="badge badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                                <td><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                                <td>
                                    <a href="?view=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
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
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
