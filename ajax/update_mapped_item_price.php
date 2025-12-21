<?php
// ajax/update_mapped_item_price.php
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
    sendJsonResponse(false, 'Please log in to continue.', 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(false, 'Invalid request method.', 'Method Not Allowed');
}

/*
|--------------------------------------------------------------------------
| Input Validation
|--------------------------------------------------------------------------
*/
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);

if (!$id || $id <= 0) {
    sendJsonResponse(false, 'Invalid mapping ID provided.', 'Invalid Request');
}

if ($price === false || $price < 0) {
    sendJsonResponse(false, 'Invalid price. Price must be 0 or greater.', 'Invalid Request');
}

/*
|--------------------------------------------------------------------------
| Check Item Mapping Exists
|--------------------------------------------------------------------------
*/
$stmt = $con->prepare("
    SELECT id 
    FROM department_item_mapping 
    WHERE id = ?
");

if (!$stmt) {
    sendJsonResponse(false, 'Failed to prepare validation query.', 'System Error');
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$mapping = $result->fetch_assoc();
$stmt->close();

if (!$mapping) {
    sendJsonResponse(false, 'Mapping not found.', 'Not Found');
}

/*
|--------------------------------------------------------------------------
| Update Price
|--------------------------------------------------------------------------
*/
$update = $con->prepare("
    UPDATE department_item_mapping 
    SET department_specific_price = ?, updated_at = NOW()
    WHERE id = ?
");

if (!$update) {
    sendJsonResponse(false, 'Failed to prepare update query.', 'System Error');
}

$update->bind_param("di", $price, $id);

if (!$update->execute()) {
    sendJsonResponse(false, 'Failed to update department-specific price.', 'Error');
}

if ($update->affected_rows === 0) {
    sendJsonResponse(false, 'No changes were made to the price.', 'Info');
}

$update->close();

/*
|--------------------------------------------------------------------------
| Success Response
|--------------------------------------------------------------------------
*/
sendJsonResponse(
    true,
    'Department-specific price updated successfully.',
    'Success',
    [
        'mapping_id' => $id,
        'price'      => $price
    ]
);
