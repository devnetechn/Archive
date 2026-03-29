<?php
$role = current_user_role();
?>
<div class="sidebar text-white" id="sidebar-wrapper">
    <div class="sidebar-heading d-flex align-items-center">
        <img src="<?= BASE_URL ?>assets/img/sis.png" alt="Logo" class="sidebar-logo">
        <span class="fw-bold">Capstone Archive</span>
    </div>
    <div class="list-group list-group-flush">
        <?php if ($role === ROLE_ADMIN): ?>
            <a href="<?= BASE_URL ?>admin/dashboard.php" class="list-group-item list-group-item-action <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="<?= BASE_URL ?>admin/users.php" class="list-group-item list-group-item-action <?= $currentPage === 'users' ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i>Users
            </a>
            <a href="<?= BASE_URL ?>admin/departments.php" class="list-group-item list-group-item-action <?= $currentPage === 'departments' ? 'active' : '' ?>">
                <i class="bi bi-building me-2"></i>Departments
            </a>
            <a href="<?= BASE_URL ?>admin/programs.php" class="list-group-item list-group-item-action <?= $currentPage === 'programs' ? 'active' : '' ?>">
                <i class="bi bi-journal-text me-2"></i>Programs
            </a>
            <a href="<?= BASE_URL ?>admin/projects.php" class="list-group-item list-group-item-action <?= $currentPage === 'projects' ? 'active' : '' ?>">
                <i class="bi bi-folder me-2"></i>Projects
            </a>
            <a href="<?= BASE_URL ?>admin/reports.php" class="list-group-item list-group-item-action <?= $currentPage === 'reports' ? 'active' : '' ?>">
                <i class="bi bi-graph-up me-2"></i>Reports
            </a>
            <a href="<?= BASE_URL ?>admin/activity-log.php" class="list-group-item list-group-item-action <?= $currentPage === 'activity-log' ? 'active' : '' ?>">
                <i class="bi bi-clock-history me-2"></i>Activity Log
            </a>
            <a href="<?= BASE_URL ?>admin/settings.php" class="list-group-item list-group-item-action <?= $currentPage === 'settings' ? 'active' : '' ?>">
                <i class="bi bi-gear me-2"></i>Settings
            </a>
        <?php elseif ($role === ROLE_FACULTY): ?>
            <a href="<?= BASE_URL ?>faculty/dashboard.php" class="list-group-item list-group-item-action <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="<?= BASE_URL ?>faculty/projects.php" class="list-group-item list-group-item-action <?= $currentPage === 'projects' ? 'active' : '' ?>">
                <i class="bi bi-folder-check me-2"></i>My Projects
            </a>
            <a href="<?= BASE_URL ?>faculty/students.php" class="list-group-item list-group-item-action <?= $currentPage === 'students' ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i>Students
            </a>
            <a href="<?= BASE_URL ?>archive/index.php" class="list-group-item list-group-item-action <?= $currentPage === 'archive' ? 'active' : '' ?>">
                <i class="bi bi-archive me-2"></i>Archive
            </a>
        <?php elseif ($role === ROLE_STUDENT): ?>
            <a href="<?= BASE_URL ?>student/dashboard.php" class="list-group-item list-group-item-action <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="<?= BASE_URL ?>student/profile.php" class="list-group-item list-group-item-action <?= $currentPage === 'profile' ? 'active' : '' ?>">
                <i class="bi bi-person me-2"></i>My Profile
            </a>
            <a href="<?= BASE_URL ?>student/submit-project.php" class="list-group-item list-group-item-action <?= $currentPage === 'submit-project' ? 'active' : '' ?>">
                <i class="bi bi-upload me-2"></i>Submit Project
            </a>
            <a href="<?= BASE_URL ?>student/my-projects.php" class="list-group-item list-group-item-action <?= $currentPage === 'my-projects' ? 'active' : '' ?>">
                <i class="bi bi-folder2-open me-2"></i>My Projects
            </a>
            <a href="<?= BASE_URL ?>archive/index.php" class="list-group-item list-group-item-action <?= $currentPage === 'archive' ? 'active' : '' ?>">
                <i class="bi bi-archive me-2"></i>Archive
            </a>
        <?php endif; ?>
    </div>
</div>
