<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: app.html");
    exit();
}

$result = $conn->query("SELECT * FROM menu_items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Place Order</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      background: #f1f3f5;
      font-family: Arial, sans-serif;
    }

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 40px 20px;
    }

    h2 {
      text-align: center;
      font-size: 32px;
      margin-bottom: 30px;
      color: #333;
    }

    form {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 15px;
      position: relative;
      transition: 0.3s;
      text-align: center;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .card input[type="checkbox"] {
      position: absolute;
      top: 10px;
      left: 10px;
      transform: scale(1.2);
    }

    .card img {
      width: 100%;
      height: 140px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
    }

    .card h4 {
      font-size: 18px;
      color: #007bff;
      margin: 8px 0 4px;
    }

    .card p {
      font-size: 16px;
      color: #555;
      margin: 4px 0;
    }

    .qty {
      margin-top: 10px;
    }

    .qty input {
      width: 60px;
      padding: 5px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    .submit-btn {
      grid-column: 1 / -1;
      margin-top: 30px;
      padding: 12px 25px;
      font-size: 18px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    .submit-btn:hover {
      background: #218838;
    }

    @media (max-width: 500px) {
      .card {
        padding: 10px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <h2>🍽️ Place Your Order</h2>
  <form method="post" action="submit_order.php">
    <?php while ($row = $result->fetch_assoc()): ?>
      <?php
        $image = !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/250x160?text=Food+Image';
      ?>
      <div class="card">
        <input type="checkbox" name="selected[]" value="<?php echo $row['id']; ?>">
        <img src="<?php echo $image; ?>" alt="Food Image">
        <h4><?php echo $row['name']; ?></h4>
        <p>৳<?php echo $row['price']; ?></p>
        <div class="qty">
          Qty: <input type="number" name="quantity[<?php echo $row['id']; ?>]" min="1">
        </div>
      </div>
    <?php endwhile; ?>

    <button type="submit" class="submit-btn">✅ Confirm Order</button>
  </form>
</div>

</body>
</html>
