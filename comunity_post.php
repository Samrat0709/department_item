<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<?php
session_start();
include('../config/db_con.php');
include './ajax/log_admin_activity.php';
// Session validation
if (!isset($_SESSION['UID'])) {
    header('location: index.php');
    exit();
}

$log_community_post = logActivity($con, 'VIEW', 'Open Community post ', 'Community post');
if (!$log_community_post['success']) {
    error_log("Failed to log activity: " . $log_community_post['message']);
}

?>

<?php $page = "comunity_post"; require './assets/components/head.php' ?>
<title>Community Posts</title>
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
                        <h1>Community Posts</h1>
                        <div class="btns">
                            <a href="./new_post" class="btn btn-sm btn-primary">+ New Post</a>
                        </div>
                    </div>
                    
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 p-0">
                                <div class="card">
                                    <div class="card-body p-3">
                                        <div class="table-responsive">
                                            <table class="" id="myTable">
                                                <thead>
                                                    <tr>
                                                        <th>SN.</th>
                                                        <th>Post Title</th>
                                                        <th>Register Date Time</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Fetch posts using prepared statement
                                                    $stmt = $con->prepare("SELECT id, title, status, register_date FROM community_post ORDER BY id DESC");
                                                    if ($stmt) {
                                                        $stmt->execute();
                                                        $result = $stmt->get_result();
                                                        
                                                        $i = 1;
                                                        while ($post_data = $result->fetch_assoc()) {
                                                            $post_id = intval($post_data['id']);
                                                            $status = intval($post_data['status']);
                                                            $isPublic = ($status == 1);
                                                            $iconClass = $isPublic ? 'text-success' : 'text-danger';
                                                            $tooltip = $isPublic ? 'Public' : 'Unlisted';
                                                    ?>
                                                            <tr>
                                                                <td>
                                                                    <?php echo $i; $i++; ?>
                                                                    <i class="fa-solid fa-globe ml-2 <?php echo $iconClass; ?>"
                                                                       title="<?php echo $tooltip; ?>"
                                                                       data-toggle="tooltip"></i>
                                                                </td>
                                                                <td><?php echo htmlspecialchars($post_data['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                                                <td><?php 
                                                                    $register_date = $post_data['register_date'];
                                                                    if ($register_date) {
                                                                        echo date('d/m/Y', strtotime($register_date)) . ' || ' . date('h:i A', strtotime($register_date));
                                                                    } else {
                                                                        echo 'N/A';
                                                                    }
                                                                ?></td>
                                                                <td>
                                                                    <div class="d-flex justify-content-center">
                                                                        <div class="dropdown">
                                                                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button" 
                                                                                    id="actionDropdown<?php echo $i; ?>" data-toggle="dropdown" 
                                                                                    aria-haspopup="true" aria-expanded="false">
                                                                                <i class="fa-solid fa-cog"></i> Actions
                                                                            </button>
                                                                            <div class="dropdown-menu" aria-labelledby="actionDropdown<?php echo $i; ?>">
                                                                                <?php
                                                                                // Determine action based on current status
                                                                                if ($status == 1) {
                                                                                    $action = 'unlist';
                                                                                    $icon_text = '<i class="fa-solid fa-eye-slash"></i> Unlist';
                                                                                } else {
                                                                                    $action = 'publish';
                                                                                    $icon_text = '<i class="fa-solid fa-eye"></i> Publish';
                                                                                }
                                                                                ?>
                                                                                <a href="#" onclick="togglePostStatus(<?php echo $post_id; ?>, '<?php echo $action; ?>')" 
                                                                                   class="dropdown-item">
                                                                                    <?php echo $icon_text; ?>
                                                                                </a>
                                                                                <a href="./view_post?id=<?php echo $post_id; ?>" class="dropdown-item">
                                                                                    <i class="fa-solid fa-eye"></i> View
                                                                                </a>
                                                                                <a href="#" onclick="confirmDelete(<?php echo $post_id; ?>)" 
                                                                                   class="dropdown-item text-danger">
                                                                                    <i class="fa-solid fa-trash"></i> Delete
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                    <?php
                                                        }
                                                        $stmt->close();
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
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
    <script>
        let table = new DataTable('#myTable');

        function togglePostStatus(id, action) {
            // Input validation
            if (!id || !action || (action !== 'publish' && action !== 'unlist')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Request',
                    text: 'Invalid parameters provided',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Validate ID is a positive integer
            if (!Number.isInteger(id) || id <= 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Request',
                    text: 'Invalid post ID',
                    confirmButtonText: 'OK'
                });
                return;
            }

            const actionText = action === 'publish' ? 'publish' : 'unlist';
            const confirmText = `Are you sure you want to ${actionText} this post?`;

            Swal.fire({
                title: 'Confirm Action',
                text: confirmText,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: action === 'publish' ? '#28a745' : '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: `Yes, ${actionText} it!`,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    performStatusToggle(id, action);
                }
            });
        }

        function performStatusToggle(id, action) {
            Swal.fire({
                title: 'Processing...',
                text: 'Please wait while we update the post status',
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: './ajax/toggle_post_status.php',
                type: 'POST',
                data: {
                    id: parseInt(id),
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
                            text: response.message || 'Post status updated successfully',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: response.title || 'Error',
                            text: response.message || 'Failed to update post status',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();

                    let errorMessage = 'An unexpected error occurred. Please try again.';
                    let errorTitle = 'Error';

                    switch (status) {
                        case 'timeout':
                            errorMessage = 'Request timed out. Please check your connection and try again.';
                            errorTitle = 'Timeout Error';
                            break;
                        case 'error':
                            if (xhr.status === 403) {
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
                            break;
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
            // Input validation
            if (!Number.isInteger(id) || id <= 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Request',
                    text: 'Invalid post ID',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this action!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait while we delete the post',
                        icon: 'info',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    window.location.href = './ajax/delete_post?id=' + encodeURIComponent(id);
                }
            });
        }
    </script>
</body>
</html>