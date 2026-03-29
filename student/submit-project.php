<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_STUDENT);

require_once __DIR__ . '/../classes/Project.php';
require_once __DIR__ . '/../classes/FileHandler.php';
require_once __DIR__ . '/../classes/Department.php';
require_once __DIR__ . '/../classes/Program.php';
require_once __DIR__ . '/../classes/SimilarityChecker.php';
require_once __DIR__ . '/../classes/ActivityLog.php';

$deptModel = new Department();
$departments = $deptModel->getActive();

// Get faculty for adviser dropdown
$db = Database::getInstance();
$facultyStmt = $db->query("SELECT id, first_name, last_name FROM users WHERE role = 'faculty' AND status = 1 ORDER BY last_name");
$faculty = $facultyStmt->fetchAll();

// Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $errors = [];

    $title = trim($_POST['title'] ?? '');
    $abstract = trim($_POST['abstract'] ?? '');
    $keywords = trim($_POST['keywords'] ?? '');

    if (empty($title)) $errors[] = 'Title is required.';
    if (empty($abstract)) $errors[] = 'Abstract is required.';
    if (strlen($abstract) < 50) $errors[] = 'Abstract must be at least 50 characters.';

    // Upload PDF
    $pdfFilename = null;
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        $pdfFilename = FileHandler::uploadPDF($_FILES['pdf_file']);
        if (!$pdfFilename) {
            $errors[] = 'Invalid PDF file. Max size: 10MB.';
        }
    }

    if (empty($errors)) {
        $projectModel = new Project();
        $projectId = $projectModel->create([
            'title' => $title,
            'abstract' => $abstract,
            'keywords' => $keywords,
            'department_id' => $_POST['department_id'] ?? null,
            'program_id' => $_POST['program_id'] ?? null,
            'academic_year' => $_POST['academic_year'] ?? null,
            'semester' => $_POST['semester'] ?? null,
            'pdf_file' => $pdfFilename,
            'submitted_by' => current_user_id(),
            'adviser_id' => $_POST['adviser_id'] ?? null
        ]);

        // Add group members
        if (!empty($_POST['member_name'])) {
            $members = [];
            foreach ($_POST['member_name'] as $i => $name) {
                if (!empty(trim($name))) {
                    $members[] = [
                        'full_name' => trim($name),
                        'student_id' => trim($_POST['member_sid'][$i] ?? ''),
                        'role' => trim($_POST['member_role'][$i] ?? 'Member')
                    ];
                }
            }
            $projectModel->addMembers($projectId, $members);
        }

        // Run similarity check
        $checker = new SimilarityChecker();
        $results = $checker->checkSimilarity($title, $abstract, $projectId);
        if (!empty($results)) {
            $checker->storeResults($projectId, $results);
        }

        ActivityLog::log(current_user_id(), 'project_submit', "Submitted project: $title");
        set_flash('success', 'Project submitted successfully! It is now pending review.');
        header('Location: ' . BASE_URL . 'student/my-projects.php?view=' . $projectId);
        exit;
    }
}

$pageTitle = 'Submit Project';
include __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-4"><i class="bi bi-upload me-2"></i>Submit Project</h4>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header"><h5 class="mb-0">Project Details</h5></div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Project Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="title" id="projectTitle"
                       value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Abstract <span class="text-danger">*</span></label>
                <textarea class="form-control" name="abstract" id="projectAbstract" rows="6"
                          required minlength="50"><?= htmlspecialchars($_POST['abstract'] ?? '') ?></textarea>
                <div class="form-text">Minimum 50 characters.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keywords</label>
                <input type="text" class="form-control" name="keywords"
                       value="<?= htmlspecialchars($_POST['keywords'] ?? '') ?>"
                       placeholder="Separate keywords with commas">
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Department</label>
                    <select class="form-select" name="department_id" id="department_id">
                        <option value="">-- Select Department --</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= ($_POST['department_id'] ?? '') == $d['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['code'] . ' - ' . $d['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Program</label>
                    <select class="form-select" name="program_id" id="program_id">
                        <option value="">-- Select Program --</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Academic Year</label>
                    <input type="text" class="form-control" name="academic_year"
                           value="<?= htmlspecialchars($_POST['academic_year'] ?? '') ?>" placeholder="e.g. 2025-2026">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Semester</label>
                    <select class="form-select" name="semester">
                        <option value="">-- Select --</option>
                        <option value="1st" <?= ($_POST['semester'] ?? '') === '1st' ? 'selected' : '' ?>>1st Semester</option>
                        <option value="2nd" <?= ($_POST['semester'] ?? '') === '2nd' ? 'selected' : '' ?>>2nd Semester</option>
                        <option value="Summer" <?= ($_POST['semester'] ?? '') === 'Summer' ? 'selected' : '' ?>>Summer</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Adviser</label>
                    <select class="form-select" name="adviser_id">
                        <option value="">-- Select Adviser --</option>
                        <?php foreach ($faculty as $f): ?>
                            <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['last_name'] . ', ' . $f['first_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">PDF File</label>
                <input type="file" class="form-control" name="pdf_file" accept=".pdf">
                <div class="form-text">Max size: 10MB. PDF files only.</div>
            </div>
        </div>
    </div>

    <!-- Similarity Check Button -->
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Similarity Check</h5>
            <button type="button" class="btn btn-outline-info btn-sm" id="btnCheckSimilarity">
                <i class="bi bi-search me-1"></i>Check Now
            </button>
        </div>
        <div class="card-body">
            <div id="similarityResults">
                <p class="text-muted">Click "Check Now" to compare your title and abstract against existing projects.</p>
            </div>
        </div>
    </div>

    <!-- Group Members -->
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Group Members</h5>
            <button type="button" class="btn btn-outline-primary btn-sm" id="addMember">
                <i class="bi bi-plus-lg me-1"></i>Add Member
            </button>
        </div>
        <div class="card-body">
            <div id="membersContainer">
                <div class="row mb-2 member-row">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="member_name[]" placeholder="Full Name">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="member_sid[]" placeholder="Student ID">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="member_role[]" placeholder="Role" value="Member">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger btn-sm remove-member"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-lg">
        <i class="bi bi-send me-1"></i>Submit Project
    </button>
</form>

<script>
// Add member row
$('#addMember').on('click', function() {
    var row = `<div class="row mb-2 member-row">
        <div class="col-md-5"><input type="text" class="form-control" name="member_name[]" placeholder="Full Name"></div>
        <div class="col-md-3"><input type="text" class="form-control" name="member_sid[]" placeholder="Student ID"></div>
        <div class="col-md-3"><input type="text" class="form-control" name="member_role[]" placeholder="Role" value="Member"></div>
        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm remove-member"><i class="bi bi-trash"></i></button></div>
    </div>`;
    $('#membersContainer').append(row);
});

$(document).on('click', '.remove-member', function() {
    $(this).closest('.member-row').remove();
});

// AJAX similarity check
$('#btnCheckSimilarity').on('click', function() {
    var title = $('#projectTitle').val();
    var abstract = $('#projectAbstract').val();

    if (!title || !abstract || abstract.length < 50) {
        alert('Please enter a title and abstract (min 50 chars) first.');
        return;
    }

    var btn = $(this);
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Checking...');

    $.post(BASE_URL + 'ajax/check-similarity.php', {
        title: title,
        abstract: abstract,
        csrf_token: '<?= csrf_token() ?>'
    }, function(data) {
        var html = '';
        if (data.results && data.results.length > 0) {
            html = '<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Similar Project</th><th>Title Score</th><th>Abstract Score</th><th>Overall</th></tr></thead><tbody>';
            data.results.forEach(function(r) {
                var cls = r.overall_score >= 70 ? 'similarity-high' : (r.overall_score >= 40 ? 'similarity-medium' : 'similarity-low');
                html += '<tr><td>' + r.title + '</td>';
                html += '<td>' + r.title_score + '%</td>';
                html += '<td>' + r.abstract_score + '%</td>';
                html += '<td><div class="similarity-bar"><div class="progress-bar ' + cls + '" style="width:' + r.overall_score + '%">' + r.overall_score + '%</div></div></td></tr>';
            });
            html += '</tbody></table></div>';
        } else {
            html = '<div class="alert alert-success mb-0"><i class="bi bi-check-circle me-1"></i>No significant similarities found.</div>';
        }
        $('#similarityResults').html(html);
        btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i>Check Now');
    }, 'json').fail(function() {
        $('#similarityResults').html('<div class="alert alert-warning mb-0">Error checking similarity.</div>');
        btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i>Check Now');
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
