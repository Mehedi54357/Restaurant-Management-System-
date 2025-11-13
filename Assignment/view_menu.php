<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_email'])) {
    header("Location: app.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Menu</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .menu-container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 30px;
    }

    h2 {
      text-align: center;
      font-size: 36px;
      margin-bottom: 40px;
      color: #333;
    }

    .menu-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .menu-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      width: 250px;
      padding: 20px;
      text-align: center;
      transition: 0.3s ease;
    }

    .menu-card:hover {
      transform: scale(1.03);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .menu-card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 15px;
    }

    .menu-card h4 {
      font-size: 20px;
      margin: 10px 0;
      color: #007bff;
    }

    .menu-card p {
      font-size: 18px;
      color: #444;
    }

    .back-link {
      display: block;
      margin-top: 40px;
      text-align: center;
      font-size: 18px;
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="menu-container">
    <h2>🍽️ Our Delicious Menu</h2>

    <div class="menu-grid">
      <?php
      $result = $conn->query("SELECT * FROM menu_items");
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              // Optional: if you have image URL in DB, use it, else placeholder
              $image = !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/250x160?text=Food+Image';
              echo "
              <div class='menu-card'>
                <img src='$image' alt='Food Item'>
                <h4>{$row['name']}</h4>
                <p>৳{$row['price']}</p>
              </div>";
          }
      } else {
          echo "<p style='text-align:center;'>No menu items found.</p>";
      }
      ?>
    </div>

    <a class="back-link" href="customer_dashboard.php">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
