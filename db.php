<?php
$host = "sql104.infinityfree.com";
$user = "if0_4322556980";
$password = "KF6mOCmQ8k4NnE";
$database = "if0_43222880_student_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully!";
?>