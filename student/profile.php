<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_STUDENT);

require_once __DIR__ . '/../classes/StudentProfile.php';
require_once __DIR__ . '/../classes/FileHandler.php';
require_once __DIR__ . '/../classes/Department.php';
require_once __DIR__ . '/../classes/Program.php';
require_once __DIR__ . '/../classes/ActivityLog.php';

$profileModel = new StudentProfile();
$deptModel = new Department();

$profileModel->ensureProfileExists(current_user_id());
$profile = $profileModel->getByUserId(current_user_id());
$departments = $deptModel->getActive();

// Get programs for current department
$programs = [];
if (!empty($profile['department_id'])) {
    $progModel = new Program();
    $programs = $progModel->getByDepartment($profile['department_id']);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $profileModel->updateUserInfo(current_user_id(), [
            'first_name' => trim($_POST['first_name']),
            'last_name' => trim($_POST['last_name'])
        ]);
        $_SESSION['user_first_name'] = trim($_POST['first_name']);
        $_SESSION['user_last_name'] = trim($_POST['last_name']);

        $profileModel->update(current_user_id(), [
            'student_id' => trim($_POST['student_id']),
            'department_id' => $_POST['department_id'],
            'program_id' => $_POST['program_id'],
            'year_level' => $_POST['year_level'],
            'section' => trim($_POST['section']),
            'contact_number' => trim($_POST['contact_number']),
            'address' => trim($_POST['address'])
        ]);

        ActivityLog::log(current_user_id(), 'profile_update', 'Updated student profile');
        set_flash('success', 'Profile updated successfully.');
        header('Location: ' . BASE_URL . 'student/profile.php');
        exit;
    }

    if ($action === 'upload_photo' && isset($_FILES['photo'])) {
        $filename = FileHandler::uploadPhoto($_FILES['photo'], current_user_id());
        if ($filename) {
            // Delete old photo
            if ($profile['photo']) {
                FileHandler::deleteFile(PHOTO_PATH . $profile['photo']);
            }
            $profileModel->updatePhoto(current_user_id(), $filename);
            ActivityLog::log(current_user_id(), 'photo_upload', 'Updated profile photo');
            set_flash('success', 'Photo updated successfully.');
        } else {
            set_flash('danger', 'Failed to upload photo. Please check file type (JPG, PNG, GIF) and size (max 2MB).');
        }
        header('Location: ' . BASE_URL . 'student/profile.php');
        exit;
    }
}

$profile = $profileModel->getByUserId(current_user_id());
$pageTitle = 'My Profile';
include __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-4"><i class="bi bi-person me-2"></i>My Profile</h4>

<div class="row">
    <!-- Photo Upload -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <img src="<?= FileHandler::getPhotoUrl($profile['photo'] ?? null) ?>"
                     class="profile-photo mb-3" alt="Profile Photo">
                <h5><?= htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']) ?></h5>
                <p class="text-muted"><?= htmlspecialchars($profile['email']) ?></p>
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="upload_photo">
                    <div class="mb-2">
                        <input type="file" class="form-control form-control-sm" name="photo" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-camera me-1"></i>Upload Photo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Profile Form -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><h5 class="mb-0">Profile Information</h5></div>
            <div class="card-body">
                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_profile">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name"
                                   value="<?= htmlspecialchars($profile['first_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name"
                                   value="<?= htmlspecialchars($profile['last_name'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Student ID</label>
                            <input type="text" class="form-control" name="student_id"
                                   value="<?= htmlspecialchars($profile['student_id'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input type="text" class="form-control" name="contact_number"
                                   value="<?= htmlspecialchars($profile['contact_number'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <select class="form-select" name="department_id" id="department_id">
                                <option value="">-- Select Department --</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= ($profile['department_id'] ?? '') == $d['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($d['code'] . ' - ' . $d['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Program</label>
                            <select class="form-select" name="program_id" id="program_id">
                                <option value="">-- Select Program --</option>
                                <?php foreach ($programs as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= ($profile['program_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['code'] . ' - ' . $p['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Year Level</label>
                            <select class="form-select" name="year_level">
                                <option value="">-- Select --</option>
                                <?php foreach (['1st','2nd','3rd','4th','5th'] as $yr): ?>
                                    <option value="<?= $yr ?>" <?= ($profile['year_level'] ?? '') === $yr ? 'selected' : '' ?>><?= $yr ?> Year</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Section</label>
                            <input type="text" class="form-control" name="section"
                                   value="<?= htmlspecialchars($profile['section'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="2"><?= htmlspecialchars($profile['address'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
