<?php
require 'db_connect.php';
session_start();

// protect page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

// get item id
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    exit('Invalid item ID.');
}

// delete item (only if owned by user)
$sql = "DELETE FROM items WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $id, $_SESSION['user_id']);

if (mysqli_stmt_execute($stmt)) {
    header('Location: items.php');
    exit;
} else {
    echo "Error deleting item: " . mysqli_error($conn);
}
?>
