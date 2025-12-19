<?php
// ajax/toggle_department_status.php
session_start();

/*
|--------------------------------------------------------------------------
| Security Headers
|--------------------------------------------------------------------------
*/
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Content-Type: application/json");

require_once __DIR__ . '/../config/db_con.php';

$con->set_charset("utf8mb4");

/*
|--------------------------------------------------------------------------
| Helper: JSON Response
|--------------------------------------------------------------------------
*/
function sendJsonResponse(bool $success, string $message, string $title = '', array $data = []): void
{
    echo json_encode([
        'success' => $success,
        'title'   => $title,
        'message' => $message,
        'data'    => $data
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Auth & Method Check
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['UID'])) {
    sendJsonResponse(false, 'Please log in to perform this action', 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(false, 'Invalid request method', 'Method Not Allowed');
}

/*
|--------------------------------------------------------------------------
| Input Validation
|--------------------------------------------------------------------------
*/
$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$action = trim($_POST['action'] ?? '');

if (!$id || $id <= 0) {
    sendJsonResponse(false, 'Invalid department ID', 'Invalid Request');
}

if (!in_array($action, ['unlist', 'public'], true)) {
    sendJsonResponse(false, 'Invalid action', 'Invalid Request');
}

/*
|--------------------------------------------------------------------------
| Fetch Item
|--------------------------------------------------------------------------
*/
$stmt = $con->prepare("SELECT id, department_name, status FROM departments WHERE id = ?");
if (!$stmt) {
    sendJsonResponse(false, 'Database error', 'System Error');
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$department = $result->fetch_assoc();
$stmt->close();

if (!$department) {
    sendJsonResponse(false, 'Department not found', 'Not Found');
}

/*
|--------------------------------------------------------------------------
| Determine Status
|--------------------------------------------------------------------------
*/
$currentStatus = (int)$department['status'];
$newStatus = ($action === 'unlist') ? 0 : 1;

// Already in same state
if ($currentStatus === $newStatus) {
    $msg = ($newStatus === 1)
        ? 'Department is already public'
        : 'Department is already unlisted';

    sendJsonResponse(true, $msg, 'No Changes', [
        'status' => $currentStatus
    ]);
}

/*
|--------------------------------------------------------------------------
| Update Status
|--------------------------------------------------------------------------
*/
$update = $con->prepare("UPDATE departments SET status = ? WHERE id = ?");
$update->bind_param("ii", $newStatus, $id);

if (!$update->execute()) {
    sendJsonResponse(false, 'Failed to update department status', 'Error');
}

$update->close();

/*
|--------------------------------------------------------------------------
| Success Response
|--------------------------------------------------------------------------
*/
sendJsonResponse(
    true,
    ($newStatus === 1)
        ? 'Department is now public'
        : 'Department has been unlisted',
    'Success',
    [
        'department_id'        => $id,
        'previousStatus' => $currentStatus,
        'newStatus'      => $newStatus
    ]
);
