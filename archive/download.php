<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Project.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    die('Invalid request.');
}

$projectModel = new Project();
$project = $projectModel->getById($id);

if (!$project || empty($project['pdf_file'])) {
    http_response_code(404);
    die('File not found.');
}

$filePath = PROJECT_PATH . $project['pdf_file'];

if (!file_exists($filePath)) {
    http_response_code(404);
    die('File not found on server.');
}

// Increment download counter
$projectModel->incrementDownloads($id);

// Log download if user is logged in
if (is_logged_in()) {
    require_once __DIR__ . '/../classes/ActivityLog.php';
    ActivityLog::log(current_user_id(), 'download', "Downloaded project: " . $project['title']);
}

// Serve file
$filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $project['title']) . '.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

readfile($filePath);
exit;
