<?php
session_start();

require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/../vendor/autoload.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://yourdomain.com');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if (!isset($_SESSION['UID'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'POST method required']);
    exit;
}

date_default_timezone_set('Asia/Kolkata');

try {

    $type = trim($_POST['type'] ?? '');
    $item_name = trim($_POST['item_name'] ?? '');
    $item_code = trim($_POST['item_code'] ?? '');
    $item_description = $_POST['item_description'] ?? '';
    $default_price_raw = $_POST['default_price'] ?? null;
    $item_id = isset($_POST['item_id']) ? (int) $_POST['item_id'] : null;

    if (!in_array($type, ['add', 'edit'], true)) {
        throw new Exception('Invalid action type');
    }

    if ($item_name === '') {
        throw new Exception('Item name is required');
    }

    if ($item_code === '') {
        throw new Exception('Item code is required');
    }

    if ($default_price_raw === null || !is_numeric($default_price_raw)) {
        throw new Exception('Invalid price');
    }

    $default_price = (float)$default_price_raw;
    if ($default_price < 0) {
        throw new Exception('Price must be greater than or equal to 0');
    }

    // Description validation
    $plainText = trim(strip_tags($item_description));
    if ($plainText === '' || strlen($plainText) > 300) {
        throw new Exception('Item description is required (max 300 characters)');
    }

    // Insert item
    if ($type === 'add') {

        $stmt = $con->prepare("
            INSERT INTO items (item_name, item_description, item_code, default_price, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");

        if (!$stmt) {
            throw new Exception('Prepare failed');
        }

        $stmt->bind_param(
            'sssd',
            $item_name,
            $item_description,
            $item_code,
            $default_price
        );

        if (!$stmt->execute()) {
            throw new Exception('Failed to add item');
        }

        $stmt->close();
    }
    // Edit item
    else if ($type === 'edit') {

        $stmt = $con->prepare("
            UPDATE `items` SET `item_name` = ?,`item_description` = ?,`item_code` = ?,`default_price` = ?,`updated_at` = NOW() WHERE id = ?
        ");

        if (!$stmt) {
            throw new Exception('Prepare failed');
        }

        $stmt->bind_param(
            'sssdi',
            $item_name,
            $item_description,
            $item_code,
            $default_price,
            $item_id
        );

        if (!$stmt->execute()) {
            throw new Exception('Failed to edit item');
        }

        $stmt->close();
    }

    echo json_encode([
        'success' => true,
        'message' => 'Item detaild updated successfully'
    ]);

} catch (Exception $e) {

    error_log('Item Save Error: ' . $e->getMessage());

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
