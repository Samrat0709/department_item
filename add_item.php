<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<?php
session_start();
include('./config/db_con.php');
$con->set_charset("utf8mb4");

date_default_timezone_set("Asia/Kolkata");
$current_date = date('Y-m-d H:i:s');
$error_msg = '';

/**
 * Generate unique item code like ITEM1234
 *
 * @param string $prefix
 * @param int $digits
 * @return string
 */
function generateItemCode(string $prefix = 'ITEM', int $digits = 4): string
{
    $max = (10 ** $digits) - 1;
    $number = random_int(0, $max);

    return $prefix . str_pad((string)$number, $digits, '0', STR_PAD_LEFT);
}

?>
<?php
require './assets/components/head.php';
$page = "manage_items";
$page1 = "add_item";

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
                                                    maxlength="100">
                                            </div>

                                            <div class="col-md-4 mb-2">
                                                <label for="item_code">Item code <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    id="item_code"
                                                    class="form-control"
                                                    name="item_code"
                                                    value="<?php echo generateItemCode(); ?>"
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
                                                    step="0.01"
                                                    required>
                                            </div>

                                            <div class="col-12 mb-2">
                                                <label for="item_description">
                                                    Item description
                                                    <small class="text-danger"><i>(Max 300 characters)</i></small>
                                                </label>
                                                <textarea id="item_description"
                                                    name="item_description"
                                                    maxlength="300"
                                                    required></textarea>
                                            </div>

                                            <input type="hidden" name="type" id="type" value="add">

                                            <div class="col-12 mb-2">
                                                <button type="submit" name="submit" class="btn btn-primary px-5">
                                                    Add Item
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