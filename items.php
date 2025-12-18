<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<?php
session_start();
include('./config/db_con.php');
include('./vendor/autoload.php');
include './ajax/log_admin_activity.php';
if (!isset($_SESSION['UID'])) {
    header('location:index.php');
    die();
}

?>
<?php
require './assets/components/head.php';
$page = "manage_items";
$page1 = "items";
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
                            <a href="./add_item" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus"></i> New item</a>
                        </div>
                    </div>
                    <!-- Row start -->
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 p-0">
                                <div class="card">
                                    <div class="card-body p-md-3 p-2">
                                        <div class="table-responsive">
                                            <table class="" id="itemTable">
                                                <thead>
                                                    <tr>
                                                        <th>SN.</th>
                                                        <th>Name</th>
                                                        <th>Code</th>
                                                        <th>Defailt price</th>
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

    <script>
        $(document).ready(function() {
            // Initialize DataTable with server-side processing
            var table = $('#itemTable').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "ajax/get_items.php",
                    "type": "POST"
                },
                "columns": [{
                        "data": "serial",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row, meta) {
                            // Render serial number with status icon
                            const isPublic = (row.status == '1');
                            const iconClass = isPublic ? 'text-success' : 'text-danger';
                            const tooltip = isPublic ? 'Public' : 'Unlisted';

                            return data + ' <i class="fa-solid fa-globe ml-2 ' + iconClass + '" title="' + tooltip + '" data-toggle="tooltip"></i>';
                        }
                    },
                    {
                        "data": "item_name",
                        "orderable": false,
                        "searchable": true,
                        "render": function(data, type, row, meta) {
                            return $('<div>').text(data).html();
                        }
                    },
                    {
                        "data": "item_code",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row, meta) {
                            return $('<div>').text(data).html();
                        }
                    },
                    {
                        "data": "default_price",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row, meta) {
                            return $('<div>').text(data).html();
                        }
                    },
                    {
                        "data": "id",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row, meta) {
                            // Render actions dropdown
                            const isPublic = (row.status == 1);

                            let actionsHtml = '<div class="d-flex justify-content-center">' +
                                '<div class="dropdown">' +
                                '<button class="btn btn-sm btn-primary dropdown-toggle" type="button" ' +
                                'id="actionDropdown' + data + '" data-toggle="dropdown" ' +
                                'aria-haspopup="true" aria-expanded="false">' +
                                '<i class="fa-solid fa-cog"></i> Actions' +
                                '</button>' +
                                '<div class="dropdown-menu" aria-labelledby="actionDropdown' + data + '">';

                            // Toggle status action
                            if (isPublic) {
                                actionsHtml += '<a href="#" onclick="toggleItemStatus(' + data + ', \'unlist\')" class="dropdown-item text-danger">' +
                                    '<i class="fa-solid fa-ban"></i> Unlist' +
                                    '</a>';
                            } else {
                                actionsHtml += '<a href="#" onclick="toggleItemStatus(' + data + ', \'public\')" class="dropdown-item text-success">' +
                                    '<i class="fa-solid fa-check"></i> Public' +
                                    '</a>';
                            }

                            // View and Delete actions
                            actionsHtml += '<a href="./category_details?id=' + data + '" class="dropdown-item">' +
                                '<i class="fa-solid fa-eye"></i> View' +
                                '</a>' +
                                '<a href="#" onclick="confirmDelete(' + data + ')" class="dropdown-item text-danger">' +
                                '<i class="fa-solid fa-trash"></i> Delete' +
                                '</a>' +
                                '</div>' +
                                '</div>' +
                                '</div>';

                            return actionsHtml;
                        }
                    }
                ],
                "order": [],
                "columnDefs": [{
                    "targets": [0, 1, 2, 3, 4],
                    "orderable": false
                }],
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "language": {
                    "processing": "Loading items...",
                    "emptyTable": "No item found",
                    "zeroRecords": "No matching item found"
                },
                "stateSave": true,
                "stateDuration": 60 * 60 * 24,
                "responsive": true,
                "drawCallback": function(settings) {
                    $('[data-toggle="tooltip"]').tooltip();

                    // Auto-refresh for processing videos
                    const processingBadges = document.querySelectorAll('.badge-info');
                    if (processingBadges.length > 0) {
                        setTimeout(() => {
                            $('#itemTable').DataTable().ajax.reload(null, false);
                        }, 30000);
                    }
                },
                "error": function(xhr, error, thrown) {
                    console.error('DataTable Error:', error, thrown);
                    Swal.fire({
                        icon: 'error',
                        title: 'Loading Error',
                        text: 'Failed to load items. Please refresh the page.',
                        confirmButtonText: 'Refresh',
                        allowOutsideClick: false
                    }).then(() => {
                        location.reload();
                    });
                }
            });
        });

        function toggleItemStatus(id, action) {
            if (!id || !action) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Request',
                    text: 'Missing required parameters',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Processing...',
                text: 'Please wait while we update the item status',
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: './ajax/toggle_item_status.php',
                type: 'POST',
                data: {
                    id: id,
                    action: action
                },
                dataType: 'json',
                timeout: 10000,
                cache: false,
                success: function(response) {
                    Swal.close();

                    if (typeof response !== 'object' || response === null) {
                        throw new Error('Invalid response format');
                    }

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: response.title || 'Success',
                            text: response.message || 'Item status updated successfully',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            refreshItemsTable();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: response.title || 'Error',
                            text: response.message || 'Failed to update item status',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();

                    let errorMessage = 'An unexpected error occurred. Please try again.';
                    let errorTitle = 'Error';

                    if (status === 'timeout') {
                        errorMessage = 'Request timed out. Please check your connection and try again.';
                        errorTitle = 'Timeout Error';
                    } else if (xhr.status === 403) {
                        errorMessage = 'You are not authorized to perform this action.';
                        errorTitle = 'Unauthorized';
                    } else if (xhr.status === 404) {
                        errorMessage = 'The requested resource was not found.';
                        errorTitle = 'Not Found';
                    } else if (xhr.status >= 500) {
                        errorMessage = 'Server error occurred. Please try again later.';
                        errorTitle = 'Server Error';
                    } else if (xhr.status === 0) {
                        errorMessage = 'Network error. Please check your internet connection.';
                        errorTitle = 'Network Error';
                    }

                    Swal.fire({
                        icon: 'error',
                        title: errorTitle,
                        text: errorMessage,
                        confirmButtonText: 'OK'
                    });
                }
            });
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This item will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (!result.isConfirmed) return;

                Swal.fire({
                    title: 'Deleting...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: './ajax/delete_item.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        id: id
                    },

                    success: function(response) {
                        Swal.close();

                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: response.title,
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                $('#itemTable').DataTable().ajax.reload(null, false);
                            });
                        } else {
                            Swal.fire(response.title || 'Error', response.message, 'error');
                        }
                    },

                    error: function() {
                        Swal.close();
                        Swal.fire('Error', 'Server error. Please try again.', 'error');
                    }
                });
            });
        }


        function refreshItemsTable() {
            const table = $('#itemTable').DataTable();
            if (table) {
                table.ajax.reload(null, false);
            }
        }
    </script>
</body>

</html>