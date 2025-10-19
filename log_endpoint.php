<?php
// log_endpoint.php - accepts POST (application/x-www-form-urlencoded or JSON) to log events
require_once __DIR__ . '/logger.php';

$input = null;
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') !== false) {
    $input = json_decode(file_get_contents('php://input'), true);
} else {
    $input = $_POST;
}

$page = $input['page'] ?? ($_SERVER['REQUEST_URI'] ?? 'unknown');
$action = $input['action'] ?? ($input['type'] ?? 'view');
$data = $input['data'] ?? $input;

log_event($page, $action, $data);

header('Content-Type: application/json');
echo json_encode(['success' => true, 'logged' => true]);
?>
