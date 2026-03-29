<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';

function require_login(): void {
    if (!is_logged_in()) {
        set_flash('warning', 'Please login to access this page.');
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

function require_role(string ...$roles): void {
    require_login();
    if (!in_array(current_user_role(), $roles)) {
        http_response_code(403);
        set_flash('danger', 'You do not have permission to access this page.');
        header('Location: ' . BASE_URL . current_user_role() . '/dashboard.php');
        exit;
    }
}
