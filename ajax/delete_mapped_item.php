<?php
// ajax/delete_mapped_item.php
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
    jsonResponse(false, 'Please log in to continue.', 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method.', 'Method Not Allowed');
}

try {

    /*
    |--------------------------------------------------------------------------
    | Input Validation
    |--------------------------------------------------------------------------
    */
    $mappingId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$mappingId || $mappingId <= 0) {
        throw new Exception('Invalid mapping ID provided.');
    }

    /*
    |--------------------------------------------------------------------------
    | Check Mapping Exists
    |--------------------------------------------------------------------------
    */
    $checkStmt = $con->prepare("
        SELECT d.department_name 
        FROM department_item_mapping dim
        INNER JOIN departments d ON d.id = dim.department_id
        WHERE dim.id = ?
    ");

    if (!$checkStmt) {
        throw new Exception('Failed to prepare validation query.');
    }

    $checkStmt->bind_param("i", $mappingId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $department = $result->fetch_assoc();
    $checkStmt->close();

    if (!$department) {
        throw new Exception('Mapping not found or already deleted.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Mapping
    |--------------------------------------------------------------------------
    */
    $deleteStmt = $con->prepare("DELETE FROM department_item_mapping WHERE id = ?");

    if (!$deleteStmt) {
        throw new Exception('Failed to prepare delete query.');
    }

    $deleteStmt->bind_param("i", $mappingId);

    if (!$deleteStmt->execute()) {
        throw new Exception('Unable to delete mapping. Please try again.');
    }

    if ($deleteStmt->affected_rows === 0) {
        throw new Exception('No mapping was deleted.');
    }

    $deleteStmt->close();

    /*
    |--------------------------------------------------------------------------
    | Success Response
    |--------------------------------------------------------------------------
    */
    jsonResponse(
        true,
        'Mapping deleted successfully.',
        'Success',
        [
            'mapping_id'     => $mappingId,
            'department_name'=> $department['department_name']
        ]
    );

} catch (Throwable $e) {

    error_log('delete_mapped_item.php error: ' . $e->getMessage());

    jsonResponse(
        false,
        $e->getMessage(),
        'Delete Failed'
    );
}
