<?php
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

date_default_timezone_set('Asia/Kolkata');

/*
|--------------------------------------------------------------------------
| Auth Check
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['UID'])) {
    echo json_encode([
        "draw" => 0,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);
    exit;
}

require_once __DIR__ . '/../config/db_con.php';

try {

    /*
    |--------------------------------------------------------------------------
    | DataTables Params
    |--------------------------------------------------------------------------
    */
    $draw   = (int)($_POST['draw'] ?? 1);
    $start  = (int)($_POST['start'] ?? 0);
    $length = (int)($_POST['length'] ?? 10);

    $searchValue = trim($_POST['search']['value'] ?? '');
    $item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : null;

    if ($item_id === null || $item_id <= 0) {
        throw new Exception("Invalid item ID");
    }

    if ($length < 1 || $length > 100) {
        $length = 10;
    }

    /*
    |--------------------------------------------------------------------------
    | WHERE clause
    |--------------------------------------------------------------------------
    */
    $where = "dim.item_id = ?";
    $params = [$item_id];
    $types = "i";

    if ($searchValue !== '') {
        $where .= " AND (d.department_name LIKE ? OR dim.department_specific_price LIKE ?)";
        $params[] = "%{$searchValue}%";
        $params[] = "%{$searchValue}%";
        $types .= "ss";
    }

    /*
    |--------------------------------------------------------------------------
    | Total Records (without search, WITH item_id)
    |--------------------------------------------------------------------------
    */
    $totalStmt = $con->prepare("
        SELECT COUNT(*) AS total
        FROM department_item_mapping dim
        WHERE dim.item_id = ?
    ");
    $totalStmt->bind_param("i", $item_id);
    $totalStmt->execute();
    $totalRecords = (int)$totalStmt->get_result()->fetch_assoc()['total'];
    $totalStmt->close();

    /*
    |--------------------------------------------------------------------------
    | Filtered Records
    |--------------------------------------------------------------------------
    */
    $countQuery = "
        SELECT COUNT(*) AS total
        FROM department_item_mapping dim
        INNER JOIN departments d ON d.id = dim.department_id
        WHERE $where
    ";

    $countStmt = $con->prepare($countQuery);
    $countStmt->bind_param($types, ...$params);
    $countStmt->execute();
    $filteredRecords = (int)$countStmt->get_result()->fetch_assoc()['total'];
    $countStmt->close();

    /*
    |--------------------------------------------------------------------------
    | Main Query
    |--------------------------------------------------------------------------
    */
    $query = "
        SELECT 
            dim.id,
            dim.department_specific_price,
            d.department_name
        FROM department_item_mapping dim
        INNER JOIN departments d ON d.id = dim.department_id
        WHERE $where
        ORDER BY dim.id DESC
        LIMIT ?, ?
    ";

    $stmt = $con->prepare($query);

    $bindTypes = $types . "ii";
    $bindParams = array_merge($params, [$start, $length]);

    $stmt->bind_param($bindTypes, ...$bindParams);
    $stmt->execute();
    $result = $stmt->get_result();

    /*
    |--------------------------------------------------------------------------
    | Build Response Data
    |--------------------------------------------------------------------------
    */
    $data = [];
    $serial = $start + 1;

    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "serial" => $serial++,
            "id" => (int)$row['id'],
            "department_name" => htmlspecialchars($row['department_name'], ENT_QUOTES, 'UTF-8'),
            "price" => (float)$row['department_specific_price']
        ];
    }

    $stmt->close();

    /*
    |--------------------------------------------------------------------------
    | Final JSON Output
    |--------------------------------------------------------------------------
    */
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => $totalRecords,
        "recordsFiltered" => $filteredRecords,
        "data" => $data
    ]);

} catch (Throwable $e) {

    error_log("get_mapped_departments.php error: " . $e->getMessage());

    echo json_encode([
        "draw" => $draw ?? 0,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);
}
