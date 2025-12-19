<?php
require './assets/components/head.php';
$page = "manage_departments";
$page1 = "new_department";
?>
<link rel="stylesheet" href="./assets/js/editor/jodit.min.css">
<title>New department</title>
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
                        <h1>New department</h1>
                        <div class="btns">
                            <a href="./departments" class="btn btn-sm btn-danger">Cancel</a>
                        </div>
                    </div>
                    <!-- Row start -->
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 p-0">
                                <div class="card">
                                    <div class="card-body p-2">
                                        <form method="POST" enctype="multipart/form-data" class="row mb-0" id="departmentForm">

                                            <div class="col-md-6 mb-2">
                                                <label for="department_name">Department name <span class="text-danger">*</span></label>
                                                <input type="text"
                                                    id="department_name"
                                                    class="form-control"
                                                    name="department_name"
                                                    placeholder="Enter department name"
                                                    required
                                                    minlength="3"
                                                    maxlength="100">
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <label for="department_location">Department location</label>
                                                <input type="text"
                                                    id="department_location"
                                                    class="form-control"
                                                    name="department_location"
                                                    placeholder="Enter department location"
                                                    >
                                            </div>

                                            <div class="col-12 mb-2">
                                                <label for="department_description">
                                                    Department description
                                                    <small class="text-danger">*<i>(Max 300 characters)</i></small>
                                                </label>
                                                <textarea id="department_description"
                                                    name="department_description"
                                                    maxlength="300"
                                                    required></textarea>
                                            </div>

                                            <input type="hidden" name="type" id="type" value="add">

                                            <div class="col-12 mb-2">
                                                <button type="submit" name="submit" class="btn btn-primary px-5">
                                                    Add Department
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
    <script src="./assets/js/department.js?v=<?php echo time(); ?>"></script>

</body>

</html>