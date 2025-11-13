<?php
session_start();
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: app.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Staff Dashboard</title>
  <style>
    body { margin: 0; padding: 0; background: #f5f5f5; font-family: Arial; }
    .container {
      max-width: 1000px; margin: 50px auto; padding: 40px;
      background: white; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    h2 { margin-bottom: 30px; }
    .button-grid {
      display: flex; justify-content: center; gap: 30px;
    }
    .btn {
      background: #28a745; color: white; font-size: 18px;
      padding: 15px 25px; border: none; border-radius: 8px;
      text-decoration: none; cursor: pointer;
    }
    .btn:hover { background: #218838; }
    .logout {
      margin-top: 40px; display: block;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>👨‍🍳 Welcome Staff</h2>
    <div class="button-grid">
      <a href="view_orders.php" class="btn">Manage Orders</a>
      <a href="update_status.php" class="btn">Update Status</a>
    </div>
    <a class="btn logout" href="logout.php">Logout</a>
  </div>
</body>
</html>
