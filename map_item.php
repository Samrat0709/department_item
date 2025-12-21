<?php
require './assets/components/head.php';
$page = "manage_departments";
$page1 = "departments";

if (!isset($_GET['id'])) {
    showError("Id not found in URL");
    exit();
}

$department_id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if ($department_id === false) {
    showError("Invalid department ID");
    exit();
}

$department_stmt = $con->prepare("SELECT * FROM departments WHERE id = ?");
if (!$department_stmt) {
    showError("Prepare failed");
    exit();
}

$department_stmt->bind_param('i', $department_id);

if (!$department_stmt->execute()) {
    showError("Failed to execute department query");
    exit();
}

$department_result = $department_stmt->get_result();

if ($department_result->num_rows === 0) {
    showError("Department not found");
    exit();
}

$department_data = $department_result->fetch_assoc();
$department_stmt->close();

$map_stmt = $con->prepare("SELECT * FROM department_item_mapping WHERE department_id = ?");
if (!$map_stmt) {
    showError("Prepare failed");
    exit();
}
$map_stmt->bind_param('i', $department_id);

if (!$map_stmt->execute()) {
    showError("Failed to execute mapping query");
    exit();
}

$map_result = $map_stmt->get_result();
$mapped_items = [];
while ($map_data = $map_result->fetch_assoc()) {
    $mapped_items[$map_data['item_id']] = [
        'mapping_id' => $map_data['id'],
        'price'      => $map_data['department_specific_price']
    ];
}


$map_stmt->close();

function showError($message, $redirect = './departments')
{
?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: <?php echo json_encode($message); ?>,
                showConfirmButton: false,
                timer: 1500
            }).then(function() {
                window.location.href = <?php echo json_encode($redirect); ?>;
            });
        });
    </script>
<?php
}
?>
<title>Map Items</title>
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <?php require './assets/components/navbar.php' ?>

            <?php require './assets/components/sidebar.php' ?>


            <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    <div class="section-header d-flex justify-content-between">
                        <h1>Map items</h1>
                        <div class="btns">
                            <a href="./departments" class="btn btn-sm btn-primary">Departments</a>
                        </div>
                    </div>
                    <!-- Row start -->
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 p-0">
                                <div class="card">
                                    <div class="card-body p-md-3 p-2">
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <input type="text" id="itemSearch"
                                                    class="form-control"
                                                    placeholder="Search item by name or code...">
                                            </div>
                                        </div>

                                        <form method="POST" id="mapForm" class="row">
                                            <?php
                                            $item_stmt = $con->prepare("SELECT * FROM items");
                                            if (!$item_stmt) {
                                                showError("Prepare failed");
                                                exit();
                                            }

                                            if (!$item_stmt->execute()) {
                                                showError("Failed to execute item query");
                                                exit();
                                            }
                                            $item_result = $item_stmt->get_result();
                                            if ($item_result->num_rows === 0) {
                                            ?>
                                                <h1 class="text-center bold">No items found</h1>
                                                <?php
                                            } else {
                                                while ($item_data = $item_result->fetch_assoc()) {
                                                    $is_already_mapped = array_key_exists($item_data['id'], $mapped_items);
                                                ?>
                                                    <div class="col-md-4 item-card"
                                                        data-name="<?php echo strtolower($item_data['item_name']); ?>"
                                                        data-code="<?php echo strtolower($item_data['item_code']); ?>">
                                                        <div class="card shadow border p-2">
                                                            <input type="checkbox" name="map_items[<?php echo $item_data['id']; ?>][selected]" value="1" <?php echo $is_already_mapped ? 'checked' : ''; ?>>
                                                            <p>Item name: <?php echo htmlspecialchars($item_data['item_name']) ?></p>
                                                            <p>Item code: <?php echo htmlspecialchars($item_data['item_code']) ?></p>
                                                            <input type="number" name="map_items[<?php echo $item_data['id']; ?>][price]" value="<?php echo $is_already_mapped ? $mapped_items[$item_data['id']]['price'] : $item_data['default_price']; ?>" class="form-control" placeholder="Enter price" min="0" id="">
                                                        </div>
                                                    </div>
                                            <?php
                                                }
                                            }

                                            ?>
                                            <input type="hidden" name="department_id" id="department_id" value="<?php echo $department_id; ?>">

                                            <div class="col-12 mb-2">
                                                <button type="submit" name="submit" class="btn btn-primary px-5">
                                                    Save
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- row end -->

                </section>
            </div>
        </div>
    </div>



    <?php require './assets/components/script.php' ?>
    <script src="./assets/js/department.js?v=<?php echo time(); ?>"></script>
</body>

</html>