<?php
// ajax/get_mapped_items.php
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
    jsonResponse(false, 'Please login to continue.', 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method.', 'Method Not Allowed');
}

/*
|--------------------------------------------------------------------------
| Input Validation
|--------------------------------------------------------------------------
*/
$department_id = filter_input(INPUT_POST, 'department_id', FILTER_VALIDATE_INT);

if (!$department_id || $department_id <= 0) {
    jsonResponse(false, 'Invalid department ID.', 'Invalid Request');
}

try {

    /*
    |--------------------------------------------------------------------------
    | Check Department Exists
    |--------------------------------------------------------------------------
    */
    $deptStmt = $con->prepare("SELECT id FROM departments WHERE id = ?");
    $deptStmt->bind_param("i", $department_id);
    $deptStmt->execute();
    $deptResult = $deptStmt->get_result();
    $deptStmt->close();

    if ($deptResult->num_rows === 0) {
        jsonResponse(false, 'Department not found.', 'Not Found');
    }

    /*
    |--------------------------------------------------------------------------
    | Fetch Mapped Items
    |--------------------------------------------------------------------------
    */
    $stmt = $con->prepare("
        SELECT 
            i.id AS item_id,
            i.item_name,
            i.item_code,
            dim.department_specific_price
        FROM department_item_mapping dim
        INNER JOIN items i ON i.id = dim.item_id
        WHERE dim.department_id = ?
        ORDER BY i.item_name ASC
    ");

    if (!$stmt) {
        throw new Exception('Failed to prepare mapped items query.');
    }

    $stmt->bind_param("i", $department_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];

    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'item_id' => (int)$row['item_id'],
            'item_name' => htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8'),
            'item_code' => htmlspecialchars($row['item_code'], ENT_QUOTES, 'UTF-8'),
            'price' => (float)$row['department_specific_price']
        ];
    }

    $stmt->close();

    if (empty($items)) {
        jsonResponse(
            true,
            'No items mapped to this department.',
            'No Data',
            []
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Success Response
    |--------------------------------------------------------------------------
    */
    jsonResponse(
        true,
        'Mapped items fetched successfully.',
        'Success',
        $items
    );

} catch (Throwable $e) {

    error_log('get_mapped_items.php error: ' . $e->getMessage());

    jsonResponse(
        false,
        'An internal server error occurred.',
        'Server Error'
    );
}
