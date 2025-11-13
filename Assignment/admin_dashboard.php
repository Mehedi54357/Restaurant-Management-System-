<?php
session_start();
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: app.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body {
      margin: 0; padding: 0; background: #eef2f3; font-family: Arial;
    }
    .container {
      max-width: 1000px; margin: 50px auto; padding: 40px;
      background: white; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    h2 {
      margin-bottom: 30px;
    }
    .button-grid {
      display: flex; flex-wrap: wrap; justify-content: center; gap: 30px;
    }
    .btn {
      background: #007bff; color: white; font-size: 18px;
      padding: 15px 25px; border: none; border-radius: 8px;
      cursor: pointer; text-decoration: none; transition: 0.3s;
    }
    .btn:hover {
      background: #0056b3;
    }
    .logout {
      margin-top: 40px; display: block;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>👨‍💼 Welcome Admin</h2>
    <div class="button-grid">
      <a href="manage_staff.php" class="btn">Manage Staff</a>
      <a href="manage_menu.php" class="btn">Manage Menu</a>
      <a href="table_management.php" class="btn">Table Management</a>
    </div>
    <a class="btn logout" href="logout.php">Logout</a>
  </div>
</body>
</html>
