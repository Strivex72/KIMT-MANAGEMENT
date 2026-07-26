<?php
session_start();
include_once '../database/env.php';

$name = trim($_REQUEST['full_name'] ?? '');
$userName = trim($_REQUEST['userName'] ?? '');
$phone = trim($_REQUEST['phone'] ?? '');
$email = trim($_REQUEST['mail'] ?? '');
$course = $_REQUEST['course'] ?? 'Web Development';
$payment = $_REQUEST['payment'] ?? 'Cash';
$gender = $_REQUEST['gender'] ?? 'Male';
$amount = trim($_REQUEST['amount'] ?? '0');
$amount_date = trim($_REQUEST['amount_date'] ?? date('Y-m-d'));
$source = $_REQUEST['source'] ?? 'admin';

$errors = [];

if (strlen($name) < 3) {
    $errors['name_error'] = "*Name must contain at least 3 characters";
}

if (strlen($userName) < 5) {
    $errors['userName_error'] = "*Username must contain at least 5 characters";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email_error'] = "*Invalid email format";
}

if (strlen($phone) < 11) {
    $errors['phone_number_error'] = "*Phone number must contain 11 digits";
}

if (!is_numeric($amount) || $amount < 0) {
    $errors['amount_error'] = "*Please enter a valid amount";
}

if (empty($amount_date)) {
    $errors['date_error'] = "*Please select a valid date";
}

if (count($errors) > 0) {
    $_SESSION['valid_data'] = $_REQUEST;
    $_SESSION['form_errors'] = $errors;
    
    $redirect_url = ($source === 'public') ? '../public/admission.php' : '../create.php';
    header("Location: $redirect_url");
    exit();
} else {
    $name = mysqli_real_escape_string($connection, $name);
    $userName = mysqli_real_escape_string($connection, $userName);
    $phone = mysqli_real_escape_string($connection, $phone);
    $email = mysqli_real_escape_string($connection, $email);
    $course = mysqli_real_escape_string($connection, $course);
    $payment = mysqli_real_escape_string($connection, $payment);
    $gender = mysqli_real_escape_string($connection, $gender);
    $amount = (float)$amount;
    $amount_date = mysqli_real_escape_string($connection, $amount_date);

    $query = "INSERT INTO `admission_form` (`name`, `username`, `phone`, `email`, `amount`, `amount_date`, `payment`, `transaction_status`, `gender`, `course`) 
              VALUES ('$name', '$userName', '$phone', '$email', '$amount', '$amount_date', '$payment', 'Unpaid', '$gender', '$course')";
              
    $response = mysqli_query($connection, $query);

    if ($response) {
        // Clear form error session states WITHOUT wiping out admin_logged_in!
        unset($_SESSION['valid_data']);
        unset($_SESSION['form_errors']);

        if ($source === 'public') {
            $_SESSION['success_message'] = "Application submitted successfully! Our team will review your admission details.";
            header("Location: ../public/admission.php");
        } else {
            header("Location: ../list.php");
        }
        exit();
    } else {
        $_SESSION['form_errors']['db_error'] = "Database insertion failed!";
        $redirect_url = ($source === 'public') ? '../public/admission.php' : '../create.php';
        header("Location: $redirect_url");
        exit();
    }
}