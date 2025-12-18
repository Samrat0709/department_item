<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<?php
include_once("./config/db_con.php");
include_once("./vendor/autoload.php");

if (!isset($_SESSION['UID'])) {
    header("location: ./");
    die();
}
?>

<nav class="navbar navbar-expand-lg main-navbar">
    <ul class="navbar-nav mr-3">
        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
        <!-- <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li> -->
    </ul>
</nav>