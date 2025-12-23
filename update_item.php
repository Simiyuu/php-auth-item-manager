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

// fetch the item
$sql = "SELECT * FROM items WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    exit('Item not found or you do not have permission to edit it.');
}

$error = '';
// handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($product_name === '') {
        $error = 'Product name is required.';
    } else {
        $update_sql = "UPDATE items SET product_name = ?, description = ? WHERE id = ? AND user_id = ?";
        $update_stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($update_stmt, 'ssii', $product_name, $description, $id, $_SESSION['user_id']);

        if (mysqli_stmt_execute($update_stmt)) {
            header('Location: items.php');
            exit;
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($update_stmt);
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Update Item</title>
  <style>
    body{font-family:Arial;padding:20px}
    .box{max-width:600px;margin:0 auto;background:#fff;padding:20px;border-radius:6px;box-shadow:0 0 8px rgba(0,0,0,.08)}
    input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:4px}
    button{padding:10px 16px;background:#007bff;color:#fff;border:none;border-radius:4px}
    .error{color:#b00}
  </style>
</head>
<body>
  <div class="box">
    <h2>Edit Item</h2>

    <?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>

    <form method="post">
      <label>Product Name</label>
      <input type="text" name="product_name" value="<?php echo htmlspecialchars($item['product_name']); ?>" required>

      <label>Description</label>
      <textarea name="description" rows="6"><?php echo htmlspecialchars($item['description']); ?></textarea>

      <button type="submit">Update Item</button>
    </form>

    <p><a href="items.php">Back to items</a></p>
  </div>
</body>
</html>
