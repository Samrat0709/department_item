<?php
// ajax/delete_department.php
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
function jsonResponse(bool $success, string $message, string $title = 'Info', array $data = []): void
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
| Auth & Method Validation
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['UID'])) {
    jsonResponse(false, 'Please log in to perform this action', 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method', 'Method Not Allowed');
}

try {

    /*
    |--------------------------------------------------------------------------
    | Input Validation
    |--------------------------------------------------------------------------
    */
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        throw new Exception('Invalid department ID');
    }

    /*
    |--------------------------------------------------------------------------
    | Check Department Exists
    |--------------------------------------------------------------------------
    */
    $checkStmt = $con->prepare("SELECT department_name FROM departments WHERE id = ?");
    if (!$checkStmt) {
        throw new Exception('Database prepare failed (check)');
    }

    $checkStmt->bind_param("i", $id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $department = $result->fetch_assoc();
    $checkStmt->close();

    if (!$department) {
        throw new Exception('Department not found or already deleted');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Department
    |--------------------------------------------------------------------------
    */
    $deleteStmt = $con->prepare("DELETE FROM departments WHERE id = ?");
    if (!$deleteStmt) {
        throw new Exception('Database prepare failed (delete)');
    }

    $deleteStmt->bind_param("i", $id);

    if (!$deleteStmt->execute()) {
        throw new Exception('Failed to delete department');
    }

    if ($deleteStmt->affected_rows === 0) {
        throw new Exception('No department was deleted');
    }

    $deleteStmt->close();
    /*
    |--------------------------------------------------------------------------
    | Success Response
    |--------------------------------------------------------------------------
    */
    jsonResponse(
        true,
        'Department deleted successfully',
        'Success',
        ['department_id' => $id]
    );

} catch (Throwable $e) {

    error_log('Delete Item Error: ' . $e->getMessage());

    jsonResponse(
        false,
        $e->getMessage(),
        'Delete Failed'
    );
}
