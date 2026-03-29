<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/constants.php';

if (is_logged_in()) {
    $role = current_user_role();
    header('Location: ' . BASE_URL . $role . '/dashboard.php');
} else {
    header('Location: ' . BASE_URL . 'dashboard.php');
}
exit;
