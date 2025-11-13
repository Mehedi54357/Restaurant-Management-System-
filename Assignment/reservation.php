<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_email'])) {
    header("Location: app.html");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $email = $_SESSION['user_email'];
    $stmt = $conn->prepare("INSERT INTO reservations (customer_email, res_date, res_time) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $date, $time);
    $stmt->execute();
    echo "<script>alert('✅ Reservation Confirmed!'); window.location='customer_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reservation</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* Full screen body and center content */
    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      background: white;
      padding: 40px 50px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      max-width: 400px;
      width: 90%;
      box-sizing: border-box;
      text-align: center;
    }

    h2 {
      margin-bottom: 30px;
      color: #333;
      font-size: 28px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #555;
      text-align: left;
    }

    input[type="date"],
    input[type="time"] {
      width: 100%;
      padding: 10px 15px;
      margin-bottom: 25px;
      border: 1.8px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.3s;
    }

    input[type="date"]:focus,
    input[type="time"]:focus {
      outline: none;
      border-color: #007bff;
    }

    button {
      background-color: #28a745;
      color: white;
      padding: 12px 0;
      width: 100%;
      font-size: 18px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      font-weight: 700;
    }

    button:hover {
      background-color: #218838;
    }

    a {
      display: inline-block;
      margin-top: 20px;
      color: #007bff;
      text-decoration: none;
      font-weight: 600;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>📅 Make a Reservation</h2>
    <form method="post" novalidate>
      <label for="date">Reservation Date</label>
      <input type="date" name="date" id="date" required />
      <label for="time">Time</label>
      <input type="time" name="time" id="time" required />
      <button type="submit">Reserve</button>
    </form>
    <a href="customer_dashboard.php">⬅ Back</a>
  </div>
</body>
</html>
