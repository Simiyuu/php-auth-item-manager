<?php
session_start();
include "db_connect.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's items
$stmt = $conn->prepare("SELECT id, item_name, item_description, created_at FROM items WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>
    <h2>Welcome, User #<?php echo htmlspecialchars($user_id); ?>!</h2>
    <h3>Your Posted Items</h3>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div>";
            echo "<strong>" . htmlspecialchars($row['item_name']) . "</strong><br>";
            echo nl2br(htmlspecialchars($row['item_description'])) . "<br>";
            echo "<em>Posted on: " . $row['created_at'] . "</em><br>";
            echo "<a href='update_item.php?id=" . $row['id'] . "'>Edit</a> | ";
            echo "<a href='delete_item.php?id=" . $row['id'] . "'>Delete</a>";
            echo "<hr></div>";
        }
    } else {
        echo "You have not posted any items yet.";
    }

    $stmt->close();
    $conn->close();
    ?>
</body>
</html>
