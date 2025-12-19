<?php
session_start();

require_once __DIR__ . '/../config/db_con.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'POST method required']);
    exit;
}

if (!isset($_SESSION['UID'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {

    $department_id = isset($_POST['department_id'])
        ? (int) $_POST['department_id']
        : 0;

    $map_items = $_POST['map_items'] ?? [];

    if ($department_id <= 0) {
        throw new Exception('Invalid department');
    }

    if (empty($map_items) || !is_array($map_items)) {
        throw new Exception('No items selected');
    }

    // ----------------------------
    // START TRANSACTION
    // ----------------------------
    $con->begin_transaction();

    // ----------------------------
    // 1️⃣ DELETE EXISTING MAPPINGS
    // ----------------------------
    $deleteStmt = $con->prepare(
        "DELETE FROM department_item_mapping WHERE department_id = ?"
    );

    if (!$deleteStmt) {
        throw new Exception('Failed to prepare delete query');
    }

    $deleteStmt->bind_param('i', $department_id);

    if (!$deleteStmt->execute()) {
        throw new Exception('Failed to reset department mappings');
    }

    $deleteStmt->close();

    // ----------------------------
    // 2️⃣ INSERT NEW MAPPINGS
    // ----------------------------
    $insertStmt = $con->prepare("
        INSERT INTO department_item_mapping
        (department_id, item_id, department_specific_price)
        VALUES (?, ?, ?)
    ");

    if (!$insertStmt) {
        throw new Exception('Failed to prepare insert query');
    }

    foreach ($map_items as $item_id => $itemData) {

        // Extra safety
        if (
            !isset($itemData['selected']) ||
            !isset($itemData['price'])
        ) {
            continue;
        }

        $item_id = (int) $item_id;
        $price = (float) $itemData['price'];

        if ($item_id <= 0 || $price < 0) {
            throw new Exception('Invalid item or price');
        }

        $insertStmt->bind_param(
            'iid',
            $department_id,
            $item_id,
            $price
        );

        if (!$insertStmt->execute()) {
            throw new Exception('Failed to insert item mapping');
        }
    }

    $insertStmt->close();

    // ----------------------------
    // COMMIT TRANSACTION
    // ----------------------------
    $con->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Department items mapped successfully'
    ]);

} catch (Exception $e) {

    // ❌ Rollback on any failure
    if ($con->errno) {
        $con->rollback();
    }

    error_log('Department Item Mapping Error: ' . $e->getMessage());

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
