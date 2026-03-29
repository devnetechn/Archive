<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    echo json_encode(['error' => 'Invalid token']);
    exit;
}

$title = trim($_POST['title'] ?? '');
$abstract = trim($_POST['abstract'] ?? '');
$excludeId = isset($_POST['exclude_id']) ? (int)$_POST['exclude_id'] : null;

if (empty($title) || empty($abstract)) {
    echo json_encode(['error' => 'Title and abstract are required', 'results' => []]);
    exit;
}

require_once __DIR__ . '/../classes/SimilarityChecker.php';
$checker = new SimilarityChecker();
$results = $checker->checkSimilarity($title, $abstract, $excludeId);

echo json_encode(['results' => $results]);
