<?php
$alertTypes = ['success', 'danger', 'warning', 'info'];
foreach ($alertTypes as $type):
    $message = get_flash($type);
    if ($message):
?>
<div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($message) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; endforeach; ?>
