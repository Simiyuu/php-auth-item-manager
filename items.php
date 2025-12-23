<?php 
require 'db_connect.php';
session_start();

// protect page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

// fetch items joined with user name
$sql = "SELECT items.id, items.user_id, items.product_name, items.description, items.created_at,
               registration.firstname, registration.lastname
        FROM items
        JOIN registration ON items.user_id = registration.id
        ORDER BY items.created_at DESC";

$res = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>All Items</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background-color: #f9f9f9;
    }
    .wrap {
      max-width: 900px;
      margin: 0 auto;
    }
    .item {
      background: #fff;
      padding: 14px;
      border-radius: 6px;
      margin-bottom: 12px;
      box-shadow: 0 0 6px rgba(0,0,0,.06);
    }
    .meta {
      color: #666;
      font-size: 13px;
      margin-bottom: 8px;
    }
    .actions {
      margin-top: 12px;
    }
    a.button {
      display: inline-block;
      padding: 8px 12px;
      background: #007bff;
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
      margin-right: 5px;
    }
    a.button:hover {
      background: #0056b3;
    }
    a.delete-btn {
      background: #dc3545;
    }
    a.delete-btn:hover {
      background: #a71d2a;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <h2>Items</h2>
    <p>
      Logged in as: <strong><?php echo htmlspecialchars($_SESSION['firstname']); ?></strong>
      — <a href="post_item.php">Post new item</a> · 
      <a href="logout.php">Logout</a>
    </p>

    <?php if ($res && mysqli_num_rows($res) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($res)): ?>
        <div class="item">
          <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
          <div class="meta">
            Posted by <?php echo htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?>
            on <?php echo htmlspecialchars($row['created_at']); ?>
          </div>
          <div class="desc"><?php echo nl2br(htmlspecialchars($row['description'])); ?></div>

          <?php if ($row['user_id'] == $_SESSION['user_id']): ?>
            <div class="actions">
              <a class="button" href="update_item.php?id=<?php echo $row['id']; ?>">Edit</a>
              <a class="button delete-btn" 
                 href="delete_item.php?id=<?php echo $row['id']; ?>" 
                 onclick="return confirm('Are you sure you want to delete this item?');">
                 Delete
              </a>
            </div>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No items yet. <a href="post_item.php" class="button">Post the first item</a></p>
    <?php endif; ?>

  </div>
</body>
</html>

