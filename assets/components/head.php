<?php $page1 = ''; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/modules/bootstrap/css/bootstrap.min.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="//cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="assets/css/custom.css?v=<?php echo time(); ?>">
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  <?php
  session_start();
  include_once("./config/db_con.php");
  include_once("./vendor/autoload.php");
  $con->set_charset("utf8mb4");
  date_default_timezone_set("Asia/Kolkata");
  if (!isset($_SESSION['UID'])) {
    header("location: ./");
    die();
  }
  ?>