<?php
session_start();
include_once '../config/db_con.php';
include_once './ajax/log_admin_activity.php';

$result = logActivity($con, 'LOGOUT', 'Admin logged out successfully', 'Authentication');
if (!$result['success']) {
    error_log("Failed to log activity: " . $result['message']);
}

unset($_SESSION['UID']);
header('location:./');
die();

?>
