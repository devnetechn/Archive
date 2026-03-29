<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_FACULTY);

require_once __DIR__ . '/../classes/StudentProfile.php';
require_once __DIR__ . '/../classes/FileHandler.php';

$profileModel = new StudentProfile();
$students = $profileModel->getAll();

$pageTitle = 'Students';
include __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-4"><i class="bi bi-people me-2"></i>Students</h4>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table data-table">
                <thead>
                    <tr><th>Photo</th><th>Name</th><th>Student ID</th><th>Department</th><th>Program</th><th>Year</th></tr>
                </thead>
                <tbody>
                <?php foreach ($students as $s): ?>
                    <tr>
                        <td><img src="<?= FileHandler::getPhotoUrl($s['photo'] ?? null) ?>" class="profile-photo-sm" alt=""></td>
                        <td><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
                        <td><?= htmlspecialchars($s['student_id'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($s['department_name'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($s['program_name'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($s['year_level'] ?? 'N/A') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
