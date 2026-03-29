<?php
// Base paths
define('BASE_PATH', dirname(__DIR__) . '/');
define('BASE_URL', '/eko/');

// Upload paths
define('UPLOAD_PATH', BASE_PATH . 'uploads/');
define('PHOTO_PATH', UPLOAD_PATH . 'photos/');
define('PROJECT_PATH', UPLOAD_PATH . 'projects/');

// Upload limits
define('MAX_PHOTO_SIZE', 2 * 1024 * 1024);  // 2MB
define('MAX_PDF_SIZE', 10 * 1024 * 1024);    // 10MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);
define('ALLOWED_DOC_TYPES', ['application/pdf']);

// Roles
define('ROLE_ADMIN', 'admin');
define('ROLE_FACULTY', 'faculty');
define('ROLE_STUDENT', 'student');

// Project statuses
define('STATUS_PENDING', 'pending');
define('STATUS_APPROVED', 'approved');
define('STATUS_REJECTED', 'rejected');
define('STATUS_REVISION', 'revision');
