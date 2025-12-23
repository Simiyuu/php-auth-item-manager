<?php
require 'db_connect.php';
session_start();

// protect page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$error = '';
// handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name'] ?? '');
    $description  = trim($_POST['description'] ?? '');

    if ($product_name === '') {
        $error = 'Product name is required.';
    } else {
        $sql = "INSERT INTO items (user_id, product_name, description) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'iss', $_SESSION['user_id'], $product_name, $description);

        if (mysqli_stmt_execute($stmt)) {
            // on success go to items list
            header('Location: items.php');
            exit;
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Post an Item</title>
  <style>
    /* small inline styles so screenshot looks neat */
    body{font-family: Arial; padding:20px}
    .box{max-width:600px;margin:0 auto;background:#fff;padding:20px;border-radius:6px;box-shadow:0 0 8px rgba(0,0,0,.08)}
    input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:4px}
    button{padding:10px 16px;background:#007bff;color:#fff;border:none;border-radius:4px}
    .error{color:#b00}
    .links a{margin-right:10px}
  </style>
</head>
<body>
  <div class="box">
    <h2>Post an Item</h2>
    <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['firstname']); ?></strong></p>

    <?php if ($error): ?>
      <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="post_item.php">
      <label>Product name</label>
      <input type="text" name="product_name" maxlength="255" required>

      <label>Description</label>
      <textarea name="description" rows="6" placeholder="Add a short description (optional)"></textarea>

      <button type="submit">Post Item</button>
    </form>

    <p class="links">
      <a href="items.php">View all items</a>
      <a href="welcome.php">Back to Welcome</a>
      <a href="logout.php">Logout</a>
    </p>
  </div>
</body>
</html>
