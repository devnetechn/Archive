<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$departmentId = filter_input(INPUT_GET, 'department_id', FILTER_VALIDATE_INT);

if (!$departmentId) {
    echo json_encode([]);
    exit;
}

$db = Database::getInstance();
$stmt = $db->prepare("SELECT id, code, name FROM programs WHERE department_id = ? AND status = 1 ORDER BY name ASC");
$stmt->execute([$departmentId]);
$programs = $stmt->fetchAll();

echo json_encode($programs);
