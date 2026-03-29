<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Project.php';
require_once __DIR__ . '/../classes/Department.php';
require_once __DIR__ . '/../classes/Program.php';

$deptModel = new Department();
$departments = $deptModel->getActive();

$isLoggedIn = is_logged_in();
$pageTitle = 'Project Archive';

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
            <a class="navbar-brand" href="<?= BASE_URL ?>"><i class="bi bi-mortarboard-fill me-2"></i>Capstone Archive</a>
            <a href="<?= BASE_URL ?>login.php" class="btn btn-outline-light btn-sm">Login</a>
        </div>
    </nav>
    <div class="container py-4">
<?php } ?>

<h4 class="mb-4"><i class="bi bi-archive me-2"></i>Project Archive</h4>

<!-- Search & Filter -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form id="searchForm">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" id="searchQuery" placeholder="Search projects...">
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterDepartment">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['code']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterProgram">
                        <option value="">All Programs</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control" id="filterYear" placeholder="Academic Year">
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterSemester">
                        <option value="">All Semesters</option>
                        <option value="1st">1st Semester</option>
                        <option value="2nd">2nd Semester</option>
                        <option value="Summer">Summer</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Search</button>
                <button type="button" class="btn btn-outline-secondary" id="btnClear">Clear</button>
            </div>
        </form>
    </div>
</div>

<!-- Results -->
<div id="archiveResults">
    <p class="text-muted text-center py-4">Use the search above to find projects, or browse all approved projects below.</p>
</div>

<div id="projectsList">
    <?php
    $projectModel = new Project();
    $projects = $projectModel->getAll(['status' => 'approved']);
    ?>
    <?php if (empty($projects)): ?>
        <p class="text-muted text-center">No approved projects yet.</p>
    <?php else: ?>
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
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
var BASE_URL = '<?= BASE_URL ?>';

// Cascading filter: department -> program
$('#filterDepartment').on('change', function() {
    var deptId = $(this).val();
    var sel = $('#filterProgram');
    sel.html('<option value="">All Programs</option>');
    if (deptId) {
        $.get(BASE_URL + 'ajax/get-programs.php', { department_id: deptId }, function(data) {
            data.forEach(function(p) {
                sel.append('<option value="' + p.id + '">' + p.code + '</option>');
            });
        }, 'json');
    }
});

// Search form
$('#searchForm').on('submit', function(e) {
    e.preventDefault();
    var params = {
        q: $('#searchQuery').val(),
        department_id: $('#filterDepartment').val(),
        program_id: $('#filterProgram').val(),
        academic_year: $('#filterYear').val(),
        semester: $('#filterSemester').val()
    };

    $.get(BASE_URL + 'ajax/search-archive.php', params, function(html) {
        $('#projectsList').html(html);
    });
});

$('#btnClear').on('click', function() {
    $('#searchQuery, #filterYear').val('');
    $('#filterDepartment, #filterProgram, #filterSemester').val('');
    location.reload();
});
</script>

<?php if ($isLoggedIn): ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
<?php else: ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php endif; ?>
