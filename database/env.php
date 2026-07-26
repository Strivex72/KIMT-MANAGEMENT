<?php
$dbHost = 'localhost';
$dbUserName = 'root';
$dbPassword = '';
$dbName = 'student_management_db';

try {
    $connection = mysqli_connect($dbHost, $dbUserName, $dbPassword, $dbName);
} catch(\Exception $error) {
    echo "Database connection failed: " . $error->getMessage();
    exit();
}