<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../classes/Dashboard.php';

$dash = new Dashboard();

// Stats
$totalUsers      = $dash->getTotalUsers();
$totalProjects   = $dash->getTotalProjects();
$totalDepts      = $dash->getTotalDepartments();
$pendingProjects = $dash->getPendingProjects();
$approvedProjects = $dash->getApprovedProjects();
$rejectedProjects = $dash->getRejectedProjects();
$totalDownloads  = $dash->getTotalDownloads();
$totalFaculty    = $dash->getTotalFaculty();
$totalStudents   = $dash->getTotalStudents();

// Chart data
$deptData      = $dash->getProjectsByDepartment();
$statusData    = $dash->getProjectsByStatus();
$yearData      = $dash->getProjectsByYear();
$semesterData  = $dash->getProjectsBySemester();
$monthlyData   = $dash->getMonthlySubmissions(6);
$topDepts      = $dash->getTopDepartments(5);
$recentProjects = $dash->getRecentProjects(8);
$recentActivity = $dash->getRecentActivity(8);

// Approval rate
$approvalRate = $totalProjects > 0 ? round(($approvedProjects / $totalProjects) * 100) : 0;

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Dashboard</h3>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">Overview of your Capstone Archive system</p>
    </div>
    <div class="text-muted" style="font-size: 0.8rem;">
        <i class="bi bi-calendar3 me-1"></i><?= date('F d, Y') ?>
    </div>
</div>

<!-- ========== Stat Cards Row 1 ========== -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 rounded-3 p-3" style="background: rgba(102,126,234,0.1);">
                        <i class="bi bi-folder2-open fs-3" style="color: #667eea;"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Projects</p>
                        <h3 class="mb-0 fw-bold"><?= $totalProjects ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 rounded-3 p-3" style="background: rgba(245,158,11,0.1);">
                        <i class="bi bi-hourglass-split fs-3" style="color: #f59e0b;"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Pending Review</p>
                        <h3 class="mb-0 fw-bold"><?= $pendingProjects ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 rounded-3 p-3" style="background: rgba(16,185,129,0.1);">
                        <i class="bi bi-check-circle fs-3" style="color: #10b981;"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Approved</p>
                        <h3 class="mb-0 fw-bold"><?= $approvedProjects ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 rounded-3 p-3" style="background: rgba(239,68,68,0.1);">
                        <i class="bi bi-x-circle fs-3" style="color: #ef4444;"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Rejected</p>
                        <h3 class="mb-0 fw-bold"><?= $rejectedProjects ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== Stat Cards Row 2 ========== -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 rounded-3 p-3" style="background: rgba(139,92,246,0.1);">
                        <i class="bi bi-people fs-3" style="color: #8b5cf6;"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Users</p>
                        <h3 class="mb-0 fw-bold"><?= $totalUsers ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 rounded-3 p-3" style="background: rgba(6,182,212,0.1);">
                        <i class="bi bi-mortarboard fs-3" style="color: #06b6d4;"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Students</p>
                        <h3 class="mb-0 fw-bold"><?= $totalStudents ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 rounded-3 p-3" style="background: rgba(236,72,153,0.1);">
                        <i class="bi bi-person-workspace fs-3" style="color: #ec4899;"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Faculty</p>
                        <h3 class="mb-0 fw-bold"><?= $totalFaculty ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 rounded-3 p-3" style="background: rgba(20,184,166,0.1);">
                        <i class="bi bi-download fs-3" style="color: #14b8a6;"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Downloads</p>
                        <h3 class="mb-0 fw-bold"><?= $totalDownloads ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== Charts Row 1: Trends + Status ========== -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">Monthly Submission Trends</h6>
                <span class="badge bg-light text-muted" style="font-size: 0.7rem;">Last 6 months</span>
            </div>
            <div class="card-body">
                <canvas id="trendsChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">Project Status</h6>
                <span class="badge" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.7rem;"><?= $approvalRate ?>% approved</span>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ========== Charts Row 2: Department + Semester + Year ========== -->
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-semibold">Projects by Department</h6>
            </div>
            <div class="card-body">
                <canvas id="deptChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-semibold">By Semester</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="semesterChart" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-semibold">By Academic Year</h6>
            </div>
            <div class="card-body">
                <canvas id="yearChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ========== Top Departments + Activity ========== -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-semibold">Top Departments</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="padding-left: 1.25rem;">Department</th>
                                <th class="text-center">Projects</th>
                                <th class="text-center">Approved</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topDepts as $dept):
                                $pct = $dept['total'] > 0 ? round(($dept['approved'] / $dept['total']) * 100) : 0;
                            ?>
                            <tr>
                                <td style="padding-left: 1.25rem;">
                                    <span class="fw-medium"><?= htmlspecialchars($dept['code']) ?></span>
                                    <br><small class="text-muted"><?= htmlspecialchars($dept['name']) ?></small>
                                </td>
                                <td class="text-center fw-semibold"><?= $dept['total'] ?></td>
                                <td class="text-center fw-semibold text-success"><?= $dept['approved'] ?></td>
                                <td style="min-width: 120px;">
                                    <div class="progress" style="height: 6px; border-radius: 3px;">
                                        <div class="progress-bar" style="width: <?= $pct ?>%; background: linear-gradient(90deg, #667eea, #764ba2); border-radius: 3px;"></div>
                                    </div>
                                    <small class="text-muted"><?= $pct ?>%</small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($topDepts)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No department data yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">Recent Activity</h6>
                <a href="<?= BASE_URL ?>admin/activity-log.php" class="text-decoration-none" style="font-size: 0.8rem;">View all</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($recentActivity as $act):
                        $icon = 'bi-activity';
                        $color = '#64748b';
                        if (str_contains($act['action'], 'login')) { $icon = 'bi-box-arrow-in-right'; $color = '#667eea'; }
                        elseif (str_contains($act['action'], 'logout')) { $icon = 'bi-box-arrow-right'; $color = '#94a3b8'; }
                        elseif (str_contains($act['action'], 'approved')) { $icon = 'bi-check-circle-fill'; $color = '#10b981'; }
                        elseif (str_contains($act['action'], 'rejected')) { $icon = 'bi-x-circle-fill'; $color = '#ef4444'; }
                        elseif (str_contains($act['action'], 'submit') || str_contains($act['action'], 'register')) { $icon = 'bi-plus-circle-fill'; $color = '#8b5cf6'; }
                        elseif (str_contains($act['action'], 'revision')) { $icon = 'bi-arrow-repeat'; $color = '#f59e0b'; }
                    ?>
                    <div class="list-group-item border-0 px-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="bi <?= $icon ?>" style="color: <?= $color ?>; font-size: 1.1rem;"></i>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <p class="mb-0" style="font-size: 0.85rem;">
                                    <span class="fw-medium"><?= htmlspecialchars(($act['first_name'] ?? '') . ' ' . ($act['last_name'] ?? '')) ?></span>
                                    <span class="text-muted"> <?= htmlspecialchars($act['details'] ?? $act['action']) ?></span>
                                </p>
                                <small class="text-muted"><?= date('M d, g:i A', strtotime($act['created_at'])) ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($recentActivity)): ?>
                    <div class="list-group-item border-0 text-center text-muted py-4">No activity yet</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== Recent Projects ========== -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">Recent Submissions</h6>
                <a href="<?= BASE_URL ?>admin/projects.php" class="text-decoration-none" style="font-size: 0.8rem;">View all projects</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="padding-left: 1.25rem;">Title</th>
                                <th>Submitted By</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentProjects as $rp): ?>
                            <tr>
                                <td style="padding-left: 1.25rem; max-width: 350px;">
                                    <span class="fw-medium text-truncate d-block"><?= htmlspecialchars($rp['title']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($rp['first_name'] . ' ' . $rp['last_name']) ?></td>
                                <td><span class="badge badge-<?= $rp['status'] ?>"><?= ucfirst($rp['status']) ?></span></td>
                                <td><small class="text-muted"><?= date('M d, Y', strtotime($rp['created_at'])) ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentProjects)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No projects submitted yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== Chart.js Scripts ========== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var colors = {
        primary: '#667eea', accent: '#764ba2', success: '#10b981',
        warning: '#f59e0b', danger: '#ef4444', info: '#06b6d4',
        purple: '#8b5cf6', pink: '#ec4899', teal: '#14b8a6', muted: '#94a3b8'
    };

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#64748b';

    // 1. Monthly Trends (Area Chart)
    new Chart(document.getElementById('trendsChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($monthlyData, 'label')) ?>,
            datasets: [
                {
                    label: 'Submissions', data: <?= json_encode(array_map('intval', array_column($monthlyData, 'total'))) ?>,
                    borderColor: colors.primary, backgroundColor: 'rgba(102,126,234,0.08)',
                    fill: true, tension: 0.4, borderWidth: 2.5, pointRadius: 4,
                    pointBackgroundColor: '#fff', pointBorderColor: colors.primary, pointBorderWidth: 2, pointHoverRadius: 6
                },
                {
                    label: 'Approved', data: <?= json_encode(array_map('intval', array_column($monthlyData, 'approved'))) ?>,
                    borderColor: colors.success, backgroundColor: 'rgba(16,185,129,0.05)',
                    fill: true, tension: 0.4, borderWidth: 2, pointRadius: 3,
                    pointBackgroundColor: '#fff', pointBorderColor: colors.success, pointBorderWidth: 2
                },
                {
                    label: 'Pending', data: <?= json_encode(array_map('intval', array_column($monthlyData, 'pending'))) ?>,
                    borderColor: colors.warning, backgroundColor: 'transparent',
                    fill: false, tension: 0.4, borderWidth: 2, borderDash: [5, 5], pointRadius: 3,
                    pointBackgroundColor: '#fff', pointBorderColor: colors.warning, pointBorderWidth: 2
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, pointStyle: 'circle', padding: 15, font: { size: 11 } } },
                tooltip: { backgroundColor: '#1e293b', padding: 12, cornerRadius: 8, usePointStyle: true }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } }
            }
        }
    });

    // 2. Status Doughnut
    var statusMap = { pending: colors.warning, approved: colors.success, rejected: colors.danger, revision: colors.info };
    var sLabels = <?= json_encode(array_column($statusData, 'label')) ?>;
    var sValues = <?= json_encode(array_map('intval', array_column($statusData, 'value'))) ?>;

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: sLabels.map(function(s) { return s.charAt(0).toUpperCase() + s.slice(1); }),
            datasets: [{ data: sValues, backgroundColor: sLabels.map(function(s) { return statusMap[s] || colors.muted; }), borderWidth: 0, hoverOffset: 6 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 12, font: { size: 11 } } },
                tooltip: { backgroundColor: '#1e293b', padding: 10, cornerRadius: 8 }
            }
        }
    });

    // 3. Department Horizontal Bar
    var dLabels = <?= json_encode(array_column($deptData, 'label')) ?>;
    var dValues = <?= json_encode(array_map('intval', array_column($deptData, 'value'))) ?>;
    var dColors = [colors.primary, colors.accent, colors.info, colors.teal, colors.purple, colors.pink, colors.success, colors.warning];

    new Chart(document.getElementById('deptChart'), {
        type: 'bar',
        data: {
            labels: dLabels,
            datasets: [{
                label: 'Projects', data: dValues,
                backgroundColor: dLabels.map(function(_, i) { return dColors[i % dColors.length] + '20'; }),
                borderColor: dLabels.map(function(_, i) { return dColors[i % dColors.length]; }),
                borderWidth: 1.5, borderRadius: 6, barPercentage: 0.6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, indexAxis: 'y',
            plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', padding: 10, cornerRadius: 8 } },
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                y: { grid: { display: false } }
            }
        }
    });

    // 4. Semester Polar Area
    new Chart(document.getElementById('semesterChart'), {
        type: 'polarArea',
        data: {
            labels: <?= json_encode(array_column($semesterData, 'label')) ?>,
            datasets: [{
                data: <?= json_encode(array_map('intval', array_column($semesterData, 'value'))) ?>,
                backgroundColor: [colors.primary + '40', colors.accent + '40', colors.warning + '40', colors.muted + '30'],
                borderColor: [colors.primary, colors.accent, colors.warning, colors.muted],
                borderWidth: 1.5
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 10, font: { size: 10 } } } },
            scales: { r: { ticks: { stepSize: 1, display: false }, grid: { color: '#e2e8f0' } } }
        }
    });

    // 5. Academic Year Bar
    var yLabels = <?= json_encode(array_column($yearData, 'label')) ?>;
    var yValues = <?= json_encode(array_map('intval', array_column($yearData, 'value'))) ?>;
    var yGrad = ['rgba(102,126,234,0.7)', 'rgba(118,75,162,0.7)', 'rgba(139,92,246,0.7)', 'rgba(6,182,212,0.7)', 'rgba(16,185,129,0.7)'];

    new Chart(document.getElementById('yearChart'), {
        type: 'bar',
        data: {
            labels: yLabels,
            datasets: [{ label: 'Projects', data: yValues, backgroundColor: yLabels.map(function(_, i) { return yGrad[i % yGrad.length]; }), borderRadius: 6, barPercentage: 0.5 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } }
            }
        }
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
