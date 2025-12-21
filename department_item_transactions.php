<?php
require './assets/components/head.php';
$page = "manage_departments";
$page1 = "department_item_transactions";
?>
<title>Items</title>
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
                        <h1>Items</h1>
                        <div class="btns">
                            <a href="./new_department_item_transaction" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus"></i> New Transaction</a>
                        </div>
                    </div>
                    <!-- Row start -->
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 p-0">
                                <div class="card">
                                    <div class="card-body p-md-3 p-2">
                                        <div class="table-responsive">
                                            <table class="" id="itemSeqTable">
                                                <thead>
                                                    <tr>
                                                        <th>SN.</th>
                                                        <th>Date</th>
                                                        <th>Department</th>
                                                        <th>Item</th>
                                                        <th>Seq. No</th>
                                                        <th>Price</th>
                                                        <th>Quantity</th>
                                                        <th>Total</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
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