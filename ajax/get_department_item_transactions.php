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

    $department_id = filter_input(INPUT_POST, 'department_id', FILTER_VALIDATE_INT);
    $item_id       = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);

    if ($length < 1 || $length > 100) {
        $length = 10;
    }

    /*
    |--------------------------------------------------------------------------
    | WHERE clause
    |--------------------------------------------------------------------------
    */
    $where = "1";
    $params = [];
    $types  = "";

    if ($department_id) {
        $where .= " AND t.department_id = ?";
        $params[] = $department_id;
        $types .= "i";
    }

    if ($item_id) {
        $where .= " AND t.item_id = ?";
        $params[] = $item_id;
        $types .= "i";
    }

    if ($searchValue !== '') {
        $where .= " AND (d.department_name LIKE ? OR i.item_name LIKE ? OR DATE(t.created_at) LIKE ?)";
        $params[] = "%{$searchValue}%";
        $params[] = "%{$searchValue}%";
        $params[] = "%{$searchValue}%";
        $types .= "sss";
    }

    /*
    |--------------------------------------------------------------------------
    | Total Records
    |--------------------------------------------------------------------------
    */
    $totalResult = $con->query("SELECT COUNT(*) AS total FROM department_item_transactions");
    $totalRecords = (int)$totalResult->fetch_assoc()['total'];

    /*
    |--------------------------------------------------------------------------
    | Filtered Records
    |--------------------------------------------------------------------------
    */
    if ($where !== "1") {
        $countQuery = "
            SELECT COUNT(*) AS total
            FROM department_item_transactions t
            JOIN departments d ON d.id = t.department_id
            JOIN items i ON i.id = t.item_id
            WHERE $where
        ";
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
            t.id,
            t.seq_no,
            t.quantity,
            t.item_price,
            t.total_price,
            DATE(t.created_at) AS txn_date,
            d.department_name,
            i.item_name
        FROM department_item_transactions t
        JOIN departments d ON d.id = t.department_id
        JOIN items i ON i.id = t.item_id
        WHERE $where
        ORDER BY t.created_at DESC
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
            "serial"     => $serial++,
            "id"         => (int)$row['id'],
            "date"       => htmlspecialchars($row['txn_date'], ENT_QUOTES, 'UTF-8'),
            "department" => htmlspecialchars($row['department_name'], ENT_QUOTES, 'UTF-8'),
            "item"       => htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8'),
            "seq_no"     => (int)$row['seq_no'],
            "price"      => number_format((float)$row['item_price'], 2),
            "quantity"   => (int)$row['quantity'],
            "total"      => number_format((float)$row['total_price'], 2)
        ];
    }

    $stmt->close();

    /*
    |--------------------------------------------------------------------------
    | Final JSON Output
    |--------------------------------------------------------------------------
    */
    echo json_encode([
        "draw"            => $draw,
        "recordsTotal"    => $totalRecords,
        "recordsFiltered" => $filteredRecords,
        "data"            => $data
    ]);

} catch (Throwable $e) {

    error_log("get_department_item_transactions.php error: " . $e->getMessage());

    echo json_encode([
        "draw" => $draw ?? 0,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);
}
