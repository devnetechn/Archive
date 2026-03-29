<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();

// Handle POST - save settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . 'admin/settings.php');
        exit;
    }

    $settingsToSave = [
        'site_name'            => trim($_POST['site_name'] ?? ''),
        'max_upload_size'      => (int) ($_POST['max_upload_size'] ?? 10),
        'similarity_threshold' => (int) ($_POST['similarity_threshold'] ?? 70),
        'allowed_file_types'   => trim($_POST['allowed_file_types'] ?? 'pdf'),
        'academic_year'        => trim($_POST['academic_year'] ?? ''),
        'current_semester'     => trim($_POST['current_semester'] ?? ''),
    ];

    $stmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );

    foreach ($settingsToSave as $key => $value) {
        $stmt->execute([$key, $value]);
    }

    set_flash('success', 'Settings saved successfully.');
    header('Location: ' . BASE_URL . 'admin/settings.php');
    exit;
}

// Load current settings
$stmt = $db->query("SELECT setting_key, setting_value FROM settings");
$rows = $stmt->fetchAll();
$settings = [];
foreach ($rows as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$pageTitle = 'System Settings';
include __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-4">Settings</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Site Name</label>
                    <input type="text" class="form-control" name="site_name"
                           value="<?= htmlspecialchars($settings['site_name'] ?? 'Capstone Archive System') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Max Upload Size (MB)</label>
                    <input type="number" class="form-control" name="max_upload_size" min="1" max="100"
                           value="<?= (int) ($settings['max_upload_size'] ?? 10) ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Similarity Threshold (%)</label>
                    <input type="number" class="form-control" name="similarity_threshold" min="0" max="100"
                           value="<?= (int) ($settings['similarity_threshold'] ?? 70) ?>">
                    <small class="text-muted">Projects above this threshold will be flagged as similar.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Allowed File Types</label>
                    <input type="text" class="form-control" name="allowed_file_types"
                           value="<?= htmlspecialchars($settings['allowed_file_types'] ?? 'pdf') ?>">
                    <small class="text-muted">Comma-separated list of file extensions (e.g. pdf,docx).</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Academic Year</label>
                    <input type="text" class="form-control" name="academic_year" placeholder="e.g. 2025-2026"
                           value="<?= htmlspecialchars($settings['academic_year'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Current Semester</label>
                    <select class="form-select" name="current_semester">
                        <?php
                        $semesters = ['1st', '2nd', 'Summer'];
                        $currentSem = $settings['current_semester'] ?? '1st';
                        foreach ($semesters as $sem):
                        ?>
                            <option value="<?= $sem ?>" <?= $currentSem === $sem ? 'selected' : '' ?>>
                                <?= htmlspecialchars($sem) ?> Semester
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>Save Settings
            </button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
