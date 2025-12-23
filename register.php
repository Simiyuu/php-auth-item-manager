<?php
mysqli_report(MYSQLI_REPORT_OFF);
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request');
}


$firstname = trim($_POST['firstname']);
$lastname  = trim($_POST['lastname']);
$email     = trim($_POST['email']);
$phone     = trim($_POST['phone']);
$password  = $_POST['password'];
$confirm   = $_POST['confirm_password'];


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Enter a valid email address.');
}
if ($password !== $confirm) {
    exit('Passwords do not match.');
}
if (strlen($password) < 6) {
    exit('Password must be at least 6 characters.');
}


$hashed = password_hash($password, PASSWORD_DEFAULT);


$sql = "INSERT INTO registration (`firstname`, `lastname`, email, phone, password) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'sssss', $firstname, $lastname, $email, $phone, $hashed);

if (!mysqli_stmt_execute($stmt)) {
    if (mysqli_errno($conn) == 1062) {
        echo "<script>alert('An account with that email already exists. Please log in instead.'); window.location.href='login.html';</script>";
    } else {
        echo "Database error: " . mysqli_error($conn);
    }
    exit;
} else {
    echo "<script>alert('Registration successful! You can now log in.'); window.location.href='login.html';</script>";
}


mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
