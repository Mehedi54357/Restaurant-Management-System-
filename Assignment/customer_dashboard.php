<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: app.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Customer Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      background: #f0f2f5;
      font-family: Arial, sans-serif;
    }

    .dashboard-container {
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
    }

    h2 {
      font-size: 36px;
      margin-bottom: 50px;
      color: #333;
    }

    .menu-grid {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .menu-item {
      background: #ffffff;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      width: 220px;
      height: 150px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 22px;
      font-weight: bold;
      color: #007bff;
      text-decoration: none;
      transition: 0.3s ease;
    }

    .menu-item:hover {
      background: #007bff;
      color: white;
    }

    .logout-link {
      margin-top: 50px;
      font-size: 18px;
      text-decoration: none;
      color: #ff4444;
      font-weight: bold;
    }

    .logout-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <h2>Welcome, <?= $_SESSION['user_name']; ?> 👋</h2>

    <div class="menu-grid">
      <a class="menu-item" href="view_menu.php">1️⃣ View Menu</a>
      <a class="menu-item" href="place_order.php">2️⃣ Place Order</a>
      <a class="menu-item" href="reservation.php">3️⃣ Reservation</a>
      <a class="menu-item" href="feedback.php">4️⃣ Feedback</a>
    </div>

    <a class="logout-link" href="logout.php">🚪 Logout</a>
  </div>
</body>
</html>
