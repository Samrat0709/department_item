<?php
require './assets/components/head.php';
$page = "manage_departments";
$page1 = "new_department_item_transaction";
?>
<title>Department Item Mapping</title>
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
                        <h1>Department Item Mapping</h1>
                        <div class="btns">
                            <a href="./departments" class="btn btn-sm btn-danger">Cancel</a>
                        </div>
                    </div>

                    <div class="container-fluid">
                        <div class="row">

                            <!-- Department Selection -->
                            <div class="col-md-12 p-0">
                                <div class="card">
                                    <div class="card-body p-md-3 p-2">
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <label>Select Department <span class="text-danger">*</span></label>
                                                <select class="form-control" id="department_id" onchange="fetchMappedItems()" required>
                                                    <option value="" selected disabled>-- Select Department --</option>
                                                    <?php
                                                    $dept_stmt = $con->prepare("SELECT * FROM departments WHERE status = 1 ORDER BY id DESC");
                                                    $dept_stmt->execute();
                                                    $dept_result = $dept_stmt->get_result();
                                                    if ($dept_result->num_rows > 0) {
                                                        while ($dept = $dept_result->fetch_assoc()) {
                                                            echo '<option value="' . $dept['id'] . '" >' . $dept['department_name'] . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item Mapping Table -->
                            <div class="col-md-12 mt-3 p-0">
                                <div class="card">
                                    <div class="card-body p-md-3 p-2">
                                        <h5 class="text-dark mb-3">Mapped Items</h5>

                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped" id="itemTransactionTable">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th width="10%">Seq No</th>
                                                        <th>Item Name</th>
                                                        <th width="15%">Item Price</th>
                                                        <th width="10%">Quantity</th>
                                                        <th width="15%">Total Price</th>
                                                        <th width="10%">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Add Item -->
                                        <div class="row mt-3">
                                            <div class="col-md-4">
                                                <select class="form-control" id="item_select">
                                                    <option value="">-- Select Item --</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <button class="btn btn-primary" id="addItemBtn" type="button">
                                                    <i class="fa fa-plus"></i> Add Item
                                                </button>
                                            </div>
                                        </div>


                                        <!-- Grand Total -->
                                        <div class="row mt-4">
                                            <div class="col-md-6"></div>
                                            <div class="col-md-6 text-right">
                                                <h5>
                                                    Grand Total :
                                                    <span class="badge badge-success">0</span>
                                                </h5>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <button type="button" class="btn btn-primary px-5" id="saveMappingBtn">
                                                    <i class="fa fa-save"></i> Save Mapping
                                                </button>
                                                <a href="./departments" class="btn btn-secondary px-5 ml-2">
                                                    Cancel
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </section>
            </div>
        </div>
    </div>

    <?php require './assets/components/script.php' ?>
    <script src="./assets/js/department.js?v=<?php echo time(); ?>"></script>
</body>

</html>