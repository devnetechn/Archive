<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../classes/Dashboard.php';
$dashboard = new Dashboard();

$type = $_GET['type'] ?? 'overview';

switch ($type) {
    case 'by_department':
        echo json_encode($dashboard->getProjectsByDepartment());
        break;
    case 'by_status':
        echo json_encode($dashboard->getProjectsByStatus());
        break;
    case 'by_year':
        echo json_encode($dashboard->getProjectsByYear());
        break;
    default:
        echo json_encode([
            'users' => $dashboard->getTotalUsers(),
            'projects' => $dashboard->getTotalProjects(),
            'departments' => $dashboard->getTotalDepartments(),
            'pending' => $dashboard->getPendingProjects(),
            'downloads' => $dashboard->getTotalDownloads()
        ]);
}
