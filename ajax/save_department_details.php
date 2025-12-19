<?php
session_start();

require_once __DIR__ . '/../config/db_con.php';
require_once __DIR__ . '/../vendor/autoload.php';

header('Content-Type: application/json');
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
    $department_name = trim($_POST['department_name'] ?? '');
    $department_location = trim($_POST['department_location'] ?? '');
    $department_description = $_POST['department_description'] ?? '';
    $department_id = isset($_POST['department_id']) ? (int) $_POST['department_id'] : null;

    if (!in_array($type, ['add', 'edit'], true)) {
        throw new Exception('Invalid action type');
    }

    if ($department_name === '') {
        throw new Exception('Department name is required');
    }

    // Description validation
    $plainText = trim(strip_tags($department_description));
    if ($plainText === '' || strlen($plainText) > 300) {
        throw new Exception('Department description is required (max 300 characters)');
    }

    // Insert Department
    if ($type === 'add') {

        $stmt = $con->prepare("
            INSERT INTO departments (department_name, department_description, department_location, created_at)
            VALUES (?, ?, ?, NOW())
        ");

        if (!$stmt) {
            throw new Exception('Prepare failed');
        }

        $stmt->bind_param(
            'sss',
            $department_name,
            $department_description,
            $department_location
        );

        if (!$stmt->execute()) {
            throw new Exception('Failed to add department');
        }

        $stmt->close();
    }
    // Edit Department
    else if ($type === 'edit') {

        $stmt = $con->prepare("
            UPDATE `departments` SET `department_name` = ?,`department_description` = ?,`department_location` = ?,`updated_at` = NOW() WHERE id = ?
        ");

        if (!$stmt) {
            throw new Exception('Prepare failed');
        }

        $stmt->bind_param(
            'sssi',
            $department_name,
            $department_description,
            $department_location,
            $department_id
        );

        if (!$stmt->execute()) {
            throw new Exception('Failed to edit Department');
        }

        $stmt->close();
    }

    echo json_encode([
        'success' => true,
        'message' => 'Department detaild updated successfully'
    ]);

} catch (Exception $e) {

    error_log('Department Save Error: ' . $e->getMessage());

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
