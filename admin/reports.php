<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Department.php';
require_once __DIR__ . '/../classes/Program.php';

$db        = Database::getInstance();
$deptModel = new Department();
$progModel = new Program();

$departments = $deptModel->getActive();
$programs    = $progModel->getActive();

// Build filter query
$filters = [];
$params  = [];
$where   = [];

$filterDept     = $_GET['department_id'] ?? '';
$filterProg     = $_GET['program_id'] ?? '';
$filterYear     = $_GET['academic_year'] ?? '';
$filterSemester = $_GET['semester'] ?? '';
$filterStatus   = $_GET['status'] ?? '';

if ($filterDept !== '') {
    $where[]  = 'p.department_id = ?';
    $params[] = (int) $filterDept;
}
if ($filterProg !== '') {
    $where[]  = 'p.program_id = ?';
    $params[] = (int) $filterProg;
}
if ($filterYear !== '') {
    $where[]  = 'p.academic_year = ?';
    $params[] = $filterYear;
}
if ($filterSemester !== '') {
    $where[]  = 'p.semester = ?';
    $params[] = $filterSemester;
}
if ($filterStatus !== '') {
    $where[]  = 'p.status = ?';
    $params[] = $filterStatus;
}

$sql = "SELECT p.*, d.name AS department_name, pr.name AS program_name,
               CONCAT(u.first_name, ' ', u.last_name) AS submitted_by_name
        FROM projects p
        LEFT JOIN departments d ON d.id = p.department_id
        LEFT JOIN programs pr ON pr.id = p.program_id
        LEFT JOIN users u ON u.id = p.submitted_by";

if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY p.created_at DESC';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

// Summary stats
$totalResults   = count($results);
$approvedCount  = 0;
$pendingCount   = 0;
$rejectedCount  = 0;
$revisionCount  = 0;

foreach ($results as $r) {
    switch ($r['status']) {
        case 'approved':  $approvedCount++;  break;
        case 'pending':   $pendingCount++;   break;
        case 'rejected':  $rejectedCount++;  break;
        case 'revision':  $revisionCount++;  break;
    }
}

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="projects_report_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Title', 'Submitted By', 'Department', 'Program', 'Academic Year', 'Semester', 'Status', 'Date']);

    foreach ($results as $r) {
        fputcsv($output, [
            $r['title'],
            $r['submitted_by_name'],
            $r['department_name'] ?? '',
            $r['program_name'] ?? '',
            $r['academic_year'] ?? '',
            $r['semester'] ?? '',
            ucfirst($r['status']),
            date('Y-m-d', strtotime($r['created_at'])),
        ]);
    }

    fclose($output);
    exit;
}

$pageTitle = 'Reports';
include __DIR__ . '/../includes/header.php';

$statusBadge = [
    'pending'  => 'warning',
    'approved' => 'success',
    'rejected' => 'danger',
    'revision' => 'primary',
];
?>

<h3 class="mb-4">Reports</h3>

<!-- Summary Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <h5 class="text-muted">Total Results</h5>
                <h2><?= $totalResults ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <h5 class="text-success">Approved</h5>
                <h2><?= $approvedCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <h5 class="text-warning">Pending</h5>
                <h2><?= $pendingCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <h5 class="text-danger">Rejected</h5>
                <h2><?= $rejectedCount ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Filter Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Filter Projects</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Department</label>
                <select class="form-select" name="department_id" id="filterDept">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= (int) $d['id'] ?>" <?= $filterDept == $d['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Program</label>
                <select class="form-select" name="program_id" id="filterProg">
                    <option value="">All Programs</option>
                    <?php foreach ($programs as $p): ?>
                        <option value="<?= (int) $p['id'] ?>" <?= $filterProg == $p['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Academic Year</label>
                <input type="text" class="form-control" name="academic_year" placeholder="e.g. 2025-2026"
                       value="<?= htmlspecialchars($filterYear) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Semester</label>
                <select class="form-select" name="semester">
                    <option value="">All</option>
                    <option value="1st" <?= $filterSemester === '1st' ? 'selected' : '' ?>>1st</option>
                    <option value="2nd" <?= $filterSemester === '2nd' ? 'selected' : '' ?>>2nd</option>
                    <option value="Summer" <?= $filterSemester === 'Summer' ? 'selected' : '' ?>>Summer</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="">All</option>
                    <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="approved" <?= $filterStatus === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="rejected" <?= $filterStatus === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    <option value="revision" <?= $filterStatus === 'revision' ? 'selected' : '' ?>>Revision</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-funnel me-1"></i>Apply Filters
                </button>
                <a href="<?= BASE_URL ?>admin/reports.php" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-x-lg me-1"></i>Clear
                </a>
                <?php
                    $exportParams = $_GET;
                    $exportParams['export'] = 'csv';
                ?>
                <a href="?<?= htmlspecialchars(http_build_query($exportParams)) ?>" class="btn btn-success">
                    <i class="bi bi-download me-1"></i>Export CSV
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Results Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table id="reportTable" class="table table-striped table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Submitted By</th>
                    <th>Department</th>
                    <th>Program</th>
                    <th>Year / Sem</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['title']) ?></td>
                    <td><?= htmlspecialchars($r['submitted_by_name']) ?></td>
                    <td><?= htmlspecialchars($r['department_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['program_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars(($r['academic_year'] ?? '-') . ' / ' . ($r['semester'] ?? '-')) ?></td>
                    <td>
                        <span class="badge bg-<?= $statusBadge[$r['status']] ?? 'secondary' ?>">
                            <?= htmlspecialchars(ucfirst($r['status'])) ?>
                        </span>
                    </td>
                    <td><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#reportTable').DataTable({ order: [[6, 'desc']], pageLength: 25 });

    // Cascade: when department changes, reload programs via AJAX
    $('#filterDept').on('change', function() {
        var deptId = $(this).val();
        var $prog = $('#filterProg');
        $prog.html('<option value="">All Programs</option>');
        if (deptId) {
            $.getJSON('<?= BASE_URL ?>ajax/get-programs.php', { department_id: deptId }, function(data) {
                $.each(data, function(i, p) {
                    $prog.append('<option value="' + p.id + '">' + $('<span>').text(p.name).html() + '</option>');
                });
            });
        }
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
