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
    $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
    $start  = isset($_POST['start']) ? (int)$_POST['start'] : 0;
    $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

    $searchValue = trim($_POST['search']['value'] ?? '');

    if ($length < 1 || $length > 100) {
        $length = 10;
    }

    /*
    |--------------------------------------------------------------------------
    | WHERE clause (search)
    |--------------------------------------------------------------------------
    */
    $where = "1";
    $params = [];
    $types = "";

    if ($searchValue !== '') {
        $where .= " AND (item_name LIKE ? OR item_code LIKE ?)";
        $params[] = "%{$searchValue}%";
        $params[] = "%{$searchValue}%";
        $types .= "ss";
    }

    /*
    |--------------------------------------------------------------------------
    | Total Records
    |--------------------------------------------------------------------------
    */
    $totalResult = $con->query("SELECT COUNT(*) AS total FROM items");
    $totalRecords = (int)$totalResult->fetch_assoc()['total'];

    /*
    |--------------------------------------------------------------------------
    | Filtered Records
    |--------------------------------------------------------------------------
    */
    if ($searchValue !== '') {
        $countQuery = "SELECT COUNT(*) AS total FROM items WHERE $where";
        $countStmt = $con->prepare($countQuery);
        $countStmt->bind_param($types, ...$params);
        $countStmt->execute();
        $filteredRecords = (int)$countStmt->get_result()->fetch_assoc()['total'];
        $countStmt->close();
    } else {
        $filteredRecords = $totalRecords;
    }

    /*
    |--------------------------------------------------------------------------
    | Main Query
    |--------------------------------------------------------------------------
    */
    $query = "
        SELECT 
            id,
            item_name,
            item_code,
            default_price,
            status
        FROM items
        WHERE $where
        ORDER BY id DESC
        LIMIT ?, ?
    ";

    $stmt = $con->prepare($query);

    // FIX: merge params before unpacking
    if ($searchValue !== '') {
        $bindTypes = $types . "ii";
        $bindParams = array_merge($params, [$start, $length]);
        $stmt->bind_param($bindTypes, ...$bindParams);
    } else {
        $stmt->bind_param("ii", $start, $length);
    }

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
            "serial"        => $serial++,
            "id"            => (int)$row['id'],
            "item_name"     => htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8'),
            "item_code"     => htmlspecialchars($row['item_code'], ENT_QUOTES, 'UTF-8'),
            "default_price" => number_format((float)$row['default_price'], 2),
            "status"        => (int)$row['status'],
            "is_featured"   => 0 // placeholder (JS compatibility)
        ];
    }

    $stmt->close();

    /*
    |--------------------------------------------------------------------------
    | Final JSON Output (DataTables format)
    |--------------------------------------------------------------------------
    */
    echo json_encode([
        "draw"            => $draw,
        "recordsTotal"    => $totalRecords,
        "recordsFiltered" => $filteredRecords,
        "data"            => $data
    ]);

} catch (Throwable $e) {

    error_log("get_items.php error: " . $e->getMessage());

    echo json_encode([
        "draw" => $draw ?? 0,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);
}
