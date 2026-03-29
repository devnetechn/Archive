<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role(ROLE_ADMIN);

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();

$stmt = $db->query(
    "SELECT al.*, CONCAT(u.first_name, ' ', u.last_name) AS user_name
     FROM activity_log al
     LEFT JOIN users u ON u.id = al.user_id
     ORDER BY al.created_at DESC"
);
$logs = $stmt->fetchAll();

$pageTitle = 'Activity Log';
include __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-4">Activity Log</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table id="logTable" class="table table-striped table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Details</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= date('M d, Y h:i A', strtotime($log['created_at'])) ?></td>
                    <td><?= htmlspecialchars($log['user_name'] ?? 'System') ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($log['action']) ?></span></td>
                    <td><?= htmlspecialchars($log['details'] ?? '-') ?></td>
                    <td><code><?= htmlspecialchars($log['ip_address'] ?? '-') ?></code></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#logTable').DataTable({ order: [[0, 'desc']] });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
