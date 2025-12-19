<?php
require './assets/components/head.php';
$page = "manage_items";
$page1 = "items";

if (!isset($_GET['id'])) {
    showError("Id not found in URL");
    exit();
}

$item_id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if ($item_id === false) {
    showError("Invalid item ID");
    exit();
}

$item_stmt = $con->prepare("SELECT * FROM items WHERE id = ?");
if (!$item_stmt) {
    showError("Prepare failed");
    exit();
}

$item_stmt->bind_param('i', $item_id);

if (!$item_stmt->execute()) {
    showError("Failed to execute item query");
    exit();
}

$item_result = $item_stmt->get_result();

if ($item_result->num_rows === 0) {
    showError("Item not found");
    exit();
}

$item_data = $item_result->fetch_assoc();
$item_stmt->close();

function showError($message, $redirect = './items')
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
<link rel="stylesheet" href="./assets/js/editor/jodit.min.css">
<title>New Item</title>
<style>
    .jodit-container:not(.jodit_inline) .jodit-workplace p {
        margin-bottom: 0px !important;
    }
</style>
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
                        <h1>New Item</h1>
                        <div class="btns">
                            <a href="./comunity_post" class="btn btn-sm btn-danger">Cancel</a>
                            <!--<a href="./resolved_queries" class="btn btn-sm btn-primary">Resolved Blogs</a> -->
                        </div>
                    </div>
                    <!-- Row start -->
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 p-0">
                                <div class="card">
                                    <div class="card-body p-2">
                                        <form method="POST" enctype="multipart/form-data" class="row mb-0" id="itemForm">

                                            <div class="col-md-4 mb-2">
                                                <label for="item_name">Item name <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    id="item_name"
                                                    class="form-control"
                                                    name="item_name"
                                                    placeholder="Enter item name"
                                                    required
                                                    minlength="3"
                                                    value="<?php echo htmlspecialchars($item_data['item_name']) ?>"
                                                    maxlength="100">
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label for="item_code">Item code <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    id="item_code"
                                                    class="form-control"
                                                    name="item_code"
                                                    value="<?php echo htmlspecialchars($item_data['item_code']) ?>"
                                                    readonly
                                                    required>
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label for="deafult_price">Default price <span class="text-danger">*</span></label>
                                                <input type="number"
                                                    id="deafult_price"
                                                    class="form-control"
                                                    name="deafult_price"
                                                    placeholder="Enter default price"
                                                    min="0"
                                                    value="<?php echo htmlspecialchars($item_data['default_price']) ?>"
                                                    step="0.01"
                                                    required>
                                            </div>

                                            <div class="col-12 mb-2">
                                                <label for="item_description">
                                                    Item description
                                                    <small class="text-danger">*<i>(Max 300 characters)</i></small>
                                                </label>
                                                <textarea id="item_description"
                                                    name="item_description"
                                                    maxlength="300"
                                                    required><?php echo $item_data['item_description'] ?></textarea>
                                            </div>

                                            <input type="hidden" name="type" id="type" value="edit">
                                            <input type="hidden" name="item_id" id="item_id" value="<?php echo $item_id; ?>">

                                            <div class="col-12 mb-2">
                                                <button type="submit" name="submit" class="btn btn-primary px-5">
                                                    Edit Item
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
    <script src="./assets/js/editor/jodit.min.js"></script>
    <script src="./assets/js/items.js?v=<?php echo time(); ?>"></script>

</body>

</html>