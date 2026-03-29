<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../classes/User.php';

$userModel = new User();

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . 'admin/users.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        try {
            $userModel->create([
                'email'      => trim($_POST['email']),
                'password'   => $_POST['password'],
                'first_name' => trim($_POST['first_name']),
                'last_name'  => trim($_POST['last_name']),
                'role'       => $_POST['role'],
            ]);
            set_flash('success', 'User created successfully.');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                set_flash('danger', 'A user with that email already exists.');
            } else {
                set_flash('danger', 'Failed to create user.');
            }
        }
    } elseif ($action === 'edit') {
        $id = (int) $_POST['user_id'];
        try {
            $userModel->update($id, [
                'email'      => trim($_POST['email']),
                'password'   => $_POST['password'] ?? '',
                'first_name' => trim($_POST['first_name']),
                'last_name'  => trim($_POST['last_name']),
                'role'       => $_POST['role'],
            ]);
            set_flash('success', 'User updated successfully.');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                set_flash('danger', 'A user with that email already exists.');
            } else {
                set_flash('danger', 'Failed to update user.');
            }
        }
    } elseif ($action === 'toggle_status') {
        $id = (int) $_POST['user_id'];
        $userModel->toggleStatus($id);
        set_flash('success', 'User status updated.');
    }

    header('Location: ' . BASE_URL . 'admin/users.php');
    exit;
}

$users = $userModel->getAll();

$pageTitle = 'Manage Users';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Users</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal" onclick="openAddModal()">
        <i class="bi bi-plus-lg me-1"></i>Add User
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table id="usersTable" class="table table-striped table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars(ucfirst($u['role'])) ?></span></td>
                    <td>
                        <?php if ($u['status']): ?>
                            <span class="badge bg-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" onclick='openEditModal(<?= json_encode($u) ?>)'>
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Toggle this user\'s status?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-<?= $u['status'] ? 'warning' : 'success' ?>">
                                <i class="bi bi-<?= $u['status'] ? 'toggle-on' : 'toggle-off' ?>"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="userForm">
            <?= csrf_field() ?>
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="user_id" id="formUserId" value="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="first_name" id="firstName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="last_name" id="lastName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" id="passwordLabel">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" id="password" minlength="6">
                        <small class="text-muted d-none" id="passwordHelp">Leave blank to keep current password.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" id="role" required>
                            <option value="<?= ROLE_ADMIN ?>">Admin</option>
                            <option value="<?= ROLE_FACULTY ?>">Faculty</option>
                            <option value="<?= ROLE_STUDENT ?>" selected>Student</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Save User</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#usersTable').DataTable({ order: [[0, 'asc']] });
});

function openAddModal() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('formUserId').value = '';
    document.getElementById('modalTitle').textContent = 'Add User';
    document.getElementById('submitBtn').textContent = 'Save User';
    document.getElementById('userForm').reset();
    document.getElementById('password').required = true;
    document.getElementById('passwordHelp').classList.add('d-none');
    document.getElementById('passwordLabel').innerHTML = 'Password <span class="text-danger">*</span>';
}

function openEditModal(user) {
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formUserId').value = user.id;
    document.getElementById('modalTitle').textContent = 'Edit User';
    document.getElementById('submitBtn').textContent = 'Update User';
    document.getElementById('firstName').value = user.first_name;
    document.getElementById('lastName').value = user.last_name;
    document.getElementById('email').value = user.email;
    document.getElementById('role').value = user.role;
    document.getElementById('password').value = '';
    document.getElementById('password').required = false;
    document.getElementById('passwordHelp').classList.remove('d-none');
    document.getElementById('passwordLabel').innerHTML = 'Password';
    var modal = new bootstrap.Modal(document.getElementById('userModal'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
