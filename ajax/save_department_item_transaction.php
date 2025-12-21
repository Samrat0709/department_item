<?php
session_start();

header("Content-Type: application/json");
header("X-Content-Type-Options: nosniff");

require_once __DIR__ . '/../config/db_con.php';

function jsonResponse($success, $message) {
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}

/* -------------------------
   AUTH CHECK
--------------------------*/
if (!isset($_SESSION['UID'])) {
    jsonResponse(false, 'Unauthorized access');
}

/* -------------------------
   VALIDATION
--------------------------*/
$department_id = filter_input(INPUT_POST, 'department_id', FILTER_VALIDATE_INT);
$items = $_POST['items'] ?? [];

if (!$department_id || empty($items)) {
    jsonResponse(false, 'Invalid input data');
}

try {

    $con->begin_transaction();

    $stmt = $con->prepare("
        INSERT INTO department_item_transactions
        (department_id, item_id, seq_no, item_price, quantity, total_price)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($items as $item) {

        $item_id = (int)$item['item_id'];
        $seq_no = (int)$item['seq_no'];
        $price = (float)$item['price'];
        $qty = (int)$item['quantity'];
        $total = (float)$item['total_price'];

        if ($item_id <= 0 || $qty < 1) {
            throw new Exception('Invalid item data');
        }

        $stmt->bind_param(
            "iiiddi",
            $department_id,
            $item_id,
            $seq_no,
            $price,
            $qty,
            $total
        );

        if (!$stmt->execute()) {
            throw new Exception('Failed to save item mapping');
        }
    }

    $con->commit();
    jsonResponse(true, 'Department item mapping saved successfully');

} catch (Throwable $e) {

    $con->rollback();
    error_log('Save Transaction Error: ' . $e->getMessage());
    jsonResponse(false, 'Failed to save mapping. Please try again.');
}
