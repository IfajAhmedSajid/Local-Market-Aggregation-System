<?php
// Start session
session_start();

// If user is already logged in, redirect to their dashboard
if(isset($_SESSION['role'])) {
    if($_SESSION['role'] == 'admin') {
        header("Location: admin_dashboard.php");
        exit();
    } elseif($_SESSION['role'] == 'vendor') {
        header("Location: vendor_dashboard.php");
        exit();
    }
}

// Otherwise, redirect to login page
header("Location: login.php");
exit();
