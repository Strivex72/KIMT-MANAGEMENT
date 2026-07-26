<?php
session_start();
include_once '../database/env.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'toggle_payment') {
        $current = $_GET['current_status'] ?? 'Unpaid';
        $new_status = ($current === 'Paid') ? 'Unpaid' : 'Paid';
        
        $query = "UPDATE `admission_form` SET `transaction_status` = '$new_status' WHERE `id` = $id";
        mysqli_query($connection, $query);
    } elseif ($action === 'delete') {
        $query = "DELETE FROM `admission_form` WHERE `id` = $id";
        mysqli_query($connection, $query);
    }
}

// Redirect back safely to referring page or student list
$referer = $_SERVER['HTTP_REFERER'] ?? '../list.php';
header("Location: $referer");
exit();