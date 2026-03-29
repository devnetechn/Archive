<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../classes/Department.php';

$deptModel = new Department();

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . 'admin/departments.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        try {
            $deptModel->create([
                'code' => strtoupper(trim($_POST['code'])),
                'name' => trim($_POST['name']),
            ]);
            set_flash('success', 'Department created successfully.');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                set_flash('danger', 'A department with that code already exists.');
            } else {
                set_flash('danger', 'Failed to create department.');
            }
        }
    } elseif ($action === 'edit') {
        $id = (int) $_POST['dept_id'];
        try {
            $deptModel->update($id, [
                'code' => strtoupper(trim($_POST['code'])),
                'name' => trim($_POST['name']),
            ]);
            set_flash('success', 'Department updated successfully.');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                set_flash('danger', 'A department with that code already exists.');
            } else {
                set_flash('danger', 'Failed to update department.');
            }
        }
    } elseif ($action === 'delete') {
        $id = (int) $_POST['dept_id'];
        try {
            $deptModel->delete($id);
            set_flash('success', 'Department deleted successfully.');
        } catch (PDOException $e) {
            set_flash('danger', 'Cannot delete department. It may have associated programs or projects.');
        }
    }

    header('Location: ' . BASE_URL . 'admin/departments.php');
    exit;
}

$departments = $deptModel->getAll();

$pageTitle = 'Manage Departments';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Departments</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="openAddModal()">
        <i class="bi bi-plus-lg me-1"></i>Add Department
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table id="deptTable" class="table table-striped table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Programs</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($departments as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['code']) ?></td>
                    <td><?= htmlspecialchars($d['name']) ?></td>
                    <td>
                        <?php if ($d['status']): ?>
                            <span class="badge bg-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td><?= (int) $d['program_count'] ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" onclick='openEditModal(<?= json_encode($d) ?>)'>
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this department?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="dept_id" value="<?= (int) $d['id'] ?>">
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

<!-- Department Modal -->
<div class="modal fade" id="deptModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="deptForm">
            <?= csrf_field() ?>
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="dept_id" id="formDeptId" value="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="code" id="deptCode" required maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="deptName" required maxlength="150">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Save Department</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#deptTable').DataTable({ order: [[1, 'asc']] });
});

function openAddModal() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('formDeptId').value = '';
    document.getElementById('modalTitle').textContent = 'Add Department';
    document.getElementById('submitBtn').textContent = 'Save Department';
    document.getElementById('deptForm').reset();
}

function openEditModal(dept) {
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formDeptId').value = dept.id;
    document.getElementById('modalTitle').textContent = 'Edit Department';
    document.getElementById('submitBtn').textContent = 'Update Department';
    document.getElementById('deptCode').value = dept.code;
    document.getElementById('deptName').value = dept.name;
    var modal = new bootstrap.Modal(document.getElementById('deptModal'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
