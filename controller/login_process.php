<?php
session_start();
include_once '../database/env.php';

if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($connection, trim($_POST['email']));
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Please fill in all fields.";
        header("Location: ../login.php");
        exit();
    }

    $query = "SELECT * FROM `users` WHERE `email` = '$email' LIMIT 1";
    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Check password using password_verify OR direct match
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = $user['name'];
            $_SESSION['admin_email'] = $user['email'];
            header("Location: ../index.php");
            exit();
        }
    }

    $_SESSION['login_error'] = "Invalid email or password.";
    header("Location: ../login.php");
    exit();
}