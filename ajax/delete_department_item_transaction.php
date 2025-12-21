<?php
// ajax/delete_department_item_transaction.php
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
        throw new Exception('Invalid transaction ID');
    }

    /*
    |--------------------------------------------------------------------------
    | Check Transaction Exists
    |--------------------------------------------------------------------------
    */
    $checkStmt = $con->prepare("
        SELECT 
            t.id,
            d.department_name,
            i.item_name
        FROM department_item_transactions t
        JOIN departments d ON d.id = t.department_id
        JOIN items i ON i.id = t.item_id
        WHERE t.id = ?
    ");

    if (!$checkStmt) {
        throw new Exception('Database prepare failed (check)');
    }

    $checkStmt->bind_param("i", $id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $transaction = $result->fetch_assoc();
    $checkStmt->close();

    if (!$transaction) {
        throw new Exception('Transaction not found or already deleted');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Transaction
    |--------------------------------------------------------------------------
    */
    $deleteStmt = $con->prepare(
        "DELETE FROM department_item_transactions WHERE id = ?"
    );

    if (!$deleteStmt) {
        throw new Exception('Database prepare failed (delete)');
    }

    $deleteStmt->bind_param("i", $id);

    if (!$deleteStmt->execute()) {
        throw new Exception('Failed to delete transaction');
    }

    if ($deleteStmt->affected_rows === 0) {
        throw new Exception('No transaction was deleted');
    }

    $deleteStmt->close();

    /*
    |--------------------------------------------------------------------------
    | Success Response
    |--------------------------------------------------------------------------
    */
    jsonResponse(
        true,
        'Transaction deleted successfully',
        'Success',
        [
            'transaction_id' => $id,
            'department' => $transaction['department_name'],
            'item' => $transaction['item_name']
        ]
    );

} catch (Throwable $e) {

    error_log('Delete Transaction Error: ' . $e->getMessage());

    jsonResponse(
        false,
        $e->getMessage(),
        'Delete Failed'
    );
}
