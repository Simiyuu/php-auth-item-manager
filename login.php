<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request');
}

$email = trim($_POST['email']);
$password = $_POST['password'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Enter a valid email.');
}

// Query user data
$sql = "SELECT id, firstname, password FROM registration WHERE email = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 1) {
    mysqli_stmt_bind_result($stmt, $id, $firstname, $password_hash);
    mysqli_stmt_fetch($stmt);

    // Verify the password
    if (password_verify($password, $password_hash)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['firstname'] = $firstname;

        // Redirect to protected page
        header('Location: post_item.php');
        exit;
    } else {
        echo "Invalid password.";
    }
} else {
    echo "No user found with that email.";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
