<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Project.php';

// If logged in, redirect to role dashboard
if (is_logged_in()) {
    header('Location: ' . BASE_URL . current_user_role() . '/dashboard.php');
    exit;
}

$projectModel = new Project();

// Get departments for filter
$db = Database::getInstance();
$departments = $db->query("SELECT id, name, code FROM departments ORDER BY name")->fetchAll();
$programs = $db->query("SELECT id, name, code, department_id FROM programs ORDER BY name")->fetchAll();
$academicYears = $db->query("SELECT DISTINCT academic_year FROM projects WHERE academic_year IS NOT NULL ORDER BY academic_year DESC")->fetchAll();

// Search & filter
$search = trim($_GET['q'] ?? '');
$deptFilter = $_GET['department'] ?? '';
$progFilter = $_GET['program'] ?? '';
$yearFilter = $_GET['year'] ?? '';
$semFilter = $_GET['semester'] ?? '';

$filters = [];
if ($deptFilter) $filters['department_id'] = $deptFilter;
if ($progFilter) $filters['program_id'] = $progFilter;
if ($yearFilter) $filters['academic_year'] = $yearFilter;
if ($semFilter) $filters['semester'] = $semFilter;

if (!empty($search)) {
    $projects = $projectModel->search($search, $filters);
} else {
    $filters['status'] = 'approved';
    $projects = $projectModel->getAll($filters);
}

$totalApproved = (int)$db->query("SELECT COUNT(*) FROM projects WHERE status = 'approved'")->fetchColumn();
$totalDepts = count($departments);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capstone Archive - Browse Projects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --primary-dark: #5a6fd6;
            --accent: #764ba2;
            --body-bg: #f0f2f8;
            --card-shadow: 0 2px 20px rgba(0, 0, 0, 0.06);
            --card-radius: 16px;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: #e2e8f0;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background-color: var(--body-bg);
            min-height: 100vh;
            color: var(--text-primary);
        }

        /* Navbar */
        .public-navbar {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 0;
        }

        .public-navbar .brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .public-navbar .brand img {
            width: 36px;
            height: 36px;
        }

        .btn-login-nav {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            border: none;
            border-radius: 10px;
            font-weight: 500;
            padding: 0.45rem 1.25rem;
            color: #fff;
            font-size: 0.875rem;
            transition: var(--transition);
            text-decoration: none;
        }

        .btn-login-nav:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.35);
            color: #fff;
        }

        /* Hero / Search */
        .search-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 3rem 0;
            color: #fff;
        }

        .search-hero h1 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .search-hero p {
            color: rgba(255,255,255,0.6);
            font-size: 1rem;
        }

        .search-box {
            max-width: 700px;
            margin: 1.5rem auto 0;
        }

        .search-box .input-group {
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 30px rgba(0,0,0,0.2);
        }

        .search-box .form-control {
            border: none;
            padding: 0.85rem 1.25rem;
            font-size: 1rem;
            border-radius: 0;
        }

        .search-box .form-control:focus {
            box-shadow: none;
        }

        .search-box .btn-search {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: none;
            color: #fff;
            padding: 0.85rem 1.5rem;
            font-weight: 500;
        }

        /* Stats */
        .stat-mini {
            text-align: center;
            padding: 1rem;
        }

        .stat-mini .num {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-mini .label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        /* Filter bar */
        .filter-bar {
            background: #fff;
            border-radius: var(--card-radius);
            box-shadow: var(--card-shadow);
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .filter-bar .form-select {
            border-radius: 10px;
            border: 1px solid var(--border-color);
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
        }

        /* Project cards */
        .project-card {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
            height: 100%;
        }

        .project-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .project-card .card-body {
            padding: 1.25rem;
        }

        .project-card .project-title {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-primary);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .project-card .project-abstract {
            font-size: 0.8rem;
            color: var(--text-secondary);
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 0.75rem;
            line-height: 1.5;
        }

        .project-card .project-meta {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .project-card .badge-dept {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary);
            font-weight: 500;
            font-size: 0.7rem;
            padding: 0.35em 0.7em;
            border-radius: 6px;
        }

        .project-card .badge-year {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
            font-weight: 500;
            font-size: 0.7rem;
            padding: 0.35em 0.7em;
            border-radius: 6px;
        }

        .keyword-tag {
            display: inline-block;
            background: #f1f5f9;
            color: var(--text-secondary);
            font-size: 0.7rem;
            padding: 0.2em 0.55em;
            border-radius: 4px;
            margin: 0.1rem;
        }

        .login-prompt {
            background: linear-gradient(135deg, rgba(102,126,234,0.08), rgba(118,75,162,0.08));
            border: 1px dashed var(--primary);
            border-radius: var(--card-radius);
            padding: 2rem;
            text-align: center;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }

        /* Footer */
        .public-footer {
            background: #1a1a2e;
            color: rgba(255,255,255,0.5);
            padding: 1.5rem 0;
            margin-top: 3rem;
            font-size: 0.8rem;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="public-navbar sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= BASE_URL ?>dashboard.php" class="brand">
                <img src="<?= BASE_URL ?>assets/img/sis.png" alt="Logo">
                Capstone Archive
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="<?= BASE_URL ?>login.php" class="btn-login-nav">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
                </a>
            </div>
        </div>
    </nav>

    <!-- Search Hero -->
    <section class="search-hero text-center">
        <div class="container">
            <h1>Browse Capstone Projects</h1>
            <p>Search and explore approved capstone projects. Sign in to view full details.</p>
            <div class="search-box">
                <form method="GET" action="">
                    <!-- Preserve filters -->
                    <?php if ($deptFilter): ?><input type="hidden" name="department" value="<?= htmlspecialchars($deptFilter) ?>"><?php endif; ?>
                    <?php if ($progFilter): ?><input type="hidden" name="program" value="<?= htmlspecialchars($progFilter) ?>"><?php endif; ?>
                    <?php if ($yearFilter): ?><input type="hidden" name="year" value="<?= htmlspecialchars($yearFilter) ?>"><?php endif; ?>
                    <?php if ($semFilter): ?><input type="hidden" name="semester" value="<?= htmlspecialchars($semFilter) ?>"><?php endif; ?>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search by title, abstract, or keywords..." value="<?= htmlspecialchars($search) ?>">
                        <button class="btn-search" type="submit">
                            <i class="bi bi-search me-1"></i>Search
                        </button>
                    </div>
                </form>
            </div>
            <!-- Mini stats -->
            <div class="row justify-content-center mt-4">
                <div class="col-auto">
                    <div class="stat-mini">
                        <div class="num" style="color: rgba(255,255,255,0.9);"><?= $totalApproved ?></div>
                        <div class="label" style="color: rgba(255,255,255,0.5);">Approved Projects</div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="stat-mini">
                        <div class="num" style="color: rgba(255,255,255,0.9);"><?= $totalDepts ?></div>
                        <div class="label" style="color: rgba(255,255,255,0.5);">Departments</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <div class="container mt-4">

        <!-- Filters -->
        <div class="filter-bar">
            <form method="GET" action="" class="row g-2 align-items-end">
                <?php if ($search): ?>
                    <input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>">
                <?php endif; ?>
                <div class="col-md-3">
                    <label class="form-label" style="font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;">Department</label>
                    <select name="department" class="form-select" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= $deptFilter == $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['code'] . ' - ' . $d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;">Program</label>
                    <select name="program" class="form-select" onchange="this.form.submit()">
                        <option value="">All Programs</option>
                        <?php foreach ($programs as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $progFilter == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['code'] . ' - ' . $p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;">Academic Year</label>
                    <select name="year" class="form-select" onchange="this.form.submit()">
                        <option value="">All Years</option>
                        <?php foreach ($academicYears as $y): ?>
                            <option value="<?= htmlspecialchars($y['academic_year']) ?>" <?= $yearFilter == $y['academic_year'] ? 'selected' : '' ?>><?= htmlspecialchars($y['academic_year']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;">Semester</label>
                    <select name="semester" class="form-select" onchange="this.form.submit()">
                        <option value="">All Semesters</option>
                        <option value="1st" <?= $semFilter == '1st' ? 'selected' : '' ?>>1st Semester</option>
                        <option value="2nd" <?= $semFilter == '2nd' ? 'selected' : '' ?>>2nd Semester</option>
                        <option value="Summer" <?= $semFilter == 'Summer' ? 'selected' : '' ?>>Summer</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-outline-secondary btn-sm w-100" style="border-radius:10px;padding:0.5rem;">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Results info -->
        <?php if ($search || $deptFilter || $progFilter || $yearFilter || $semFilter): ?>
            <p class="text-muted mb-3" style="font-size:0.85rem;">
                <i class="bi bi-funnel me-1"></i>
                Showing <strong><?= count($projects) ?></strong> result<?= count($projects) !== 1 ? 's' : '' ?>
                <?php if ($search): ?> for "<strong><?= htmlspecialchars($search) ?></strong>"<?php endif; ?>
            </p>
        <?php endif; ?>

        <!-- Project Cards -->
        <?php if (empty($projects)): ?>
            <div class="empty-state">
                <i class="bi bi-search d-block"></i>
                <h5>No projects found</h5>
                <p>Try adjusting your search or filters.</p>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($projects as $p): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card project-card">
                            <div class="card-body">
                                <div class="d-flex gap-1 mb-2 flex-wrap">
                                    <?php if (!empty($p['department_name'])): ?>
                                        <span class="badge-dept"><?= htmlspecialchars($p['department_name']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($p['academic_year'])): ?>
                                        <span class="badge-year"><?= htmlspecialchars($p['academic_year']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($p['semester'])): ?>
                                        <span class="badge-year"><?= htmlspecialchars($p['semester']) ?> Sem</span>
                                    <?php endif; ?>
                                </div>
                                <div class="project-title"><?= htmlspecialchars($p['title']) ?></div>
                                <div class="project-abstract"><?= htmlspecialchars($p['abstract']) ?></div>
                                <?php if (!empty($p['keywords'])): ?>
                                    <div class="mb-2">
                                        <?php foreach (array_slice(explode(',', $p['keywords']), 0, 4) as $kw): ?>
                                            <span class="keyword-tag"><?= htmlspecialchars(trim($kw)) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="project-meta d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="bi bi-person me-1"></i>
                                        <?= htmlspecialchars(($p['submitter_first'] ?? '') . ' ' . ($p['submitter_last'] ?? '')) ?>
                                    </span>
                                    <span>
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?= date('M Y', strtotime($p['created_at'])) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top text-center py-2">
                                <a href="<?= BASE_URL ?>login.php" class="text-muted" style="font-size:0.8rem;text-decoration:none;">
                                    <i class="bi bi-lock me-1"></i>Sign in to view full details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Login prompt -->
        <div class="login-prompt mt-4">
            <i class="bi bi-shield-lock" style="font-size:2rem;color:var(--primary);"></i>
            <h5 class="mt-2 mb-1">Want to read more?</h5>
            <p class="text-muted mb-3" style="font-size:0.9rem;">Sign in to view full abstracts, download PDFs, and access all project details.</p>
            <a href="<?= BASE_URL ?>login.php" class="btn-login-nav" style="display:inline-block;">
                <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
            </a>
            <span class="text-muted mx-2">or</span>
            <a href="<?= BASE_URL ?>register.php" style="color:var(--primary);font-weight:500;font-size:0.9rem;">Create an account</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="public-footer">
        <div class="container">
            Capstone Archive System &copy; <?= date('Y') ?>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
