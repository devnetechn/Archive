<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../classes/Program.php';
require_once __DIR__ . '/../classes/Department.php';

$programModel = new Program();
$deptModel    = new Department();

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . 'admin/programs.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        try {
            $programModel->create([
                'department_id' => (int) $_POST['department_id'],
                'code'          => strtoupper(trim($_POST['code'])),
                'name'          => trim($_POST['name']),
            ]);
            set_flash('success', 'Program created successfully.');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                set_flash('danger', 'A program with that code already exists.');
            } else {
                set_flash('danger', 'Failed to create program.');
            }
        }
    } elseif ($action === 'edit') {
        $id = (int) $_POST['program_id'];
        try {
            $programModel->update($id, [
                'department_id' => (int) $_POST['department_id'],
                'code'          => strtoupper(trim($_POST['code'])),
                'name'          => trim($_POST['name']),
            ]);
            set_flash('success', 'Program updated successfully.');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                set_flash('danger', 'A program with that code already exists.');
            } else {
                set_flash('danger', 'Failed to update program.');
            }
        }
    } elseif ($action === 'delete') {
        $id = (int) $_POST['program_id'];
        try {
            $programModel->delete($id);
            set_flash('success', 'Program deleted successfully.');
        } catch (PDOException $e) {
            set_flash('danger', 'Cannot delete program. It may have associated projects.');
        }
    }

    header('Location: ' . BASE_URL . 'admin/programs.php');
    exit;
}

$programs    = $programModel->getAll();
$departments = $deptModel->getActive();

$pageTitle = 'Manage Programs';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Programs</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#progModal" onclick="openAddModal()">
        <i class="bi bi-plus-lg me-1"></i>Add Program
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table id="progTable" class="table table-striped table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($programs as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['code']) ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['department_name'] ?? '-') ?></td>
                    <td>
                        <?php if ($p['status']): ?>
                            <span class="badge bg-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" onclick='openEditModal(<?= json_encode($p) ?>)'>
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this program?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="program_id" value="<?= (int) $p['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Program Modal -->
<div class="modal fade" id="progModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="progForm">
            <?= csrf_field() ?>
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="program_id" id="formProgId" value="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Program</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Department <span class="text-danger">*</span></label>
                        <select class="form-select" name="department_id" id="departmentId" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= (int) $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="code" id="progCode" required maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="progName" required maxlength="150">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Save Program</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#progTable').DataTable({ order: [[2, 'asc'], [0, 'asc']] });
});

function openAddModal() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('formProgId').value = '';
    document.getElementById('modalTitle').textContent = 'Add Program';
    document.getElementById('submitBtn').textContent = 'Save Program';
    document.getElementById('progForm').reset();
}

function openEditModal(prog) {
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formProgId').value = prog.id;
    document.getElementById('modalTitle').textContent = 'Edit Program';
    document.getElementById('submitBtn').textContent = 'Update Program';
    document.getElementById('departmentId').value = prog.department_id;
    document.getElementById('progCode').value = prog.code;
    document.getElementById('progName').value = prog.name;
    var modal = new bootstrap.Modal(document.getElementById('progModal'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
