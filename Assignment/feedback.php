<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_email'])) {
    header("Location: app.html");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = $_POST['message'];
    $rating = $_POST['rating'];
    $email = $_SESSION['user_email'];
    $stmt = $conn->prepare("INSERT INTO feedback (customer_email, message, rating) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $email, $msg, $rating);
    $stmt->execute();
    echo "<script>alert('✅ Feedback Sent!'); window.location='customer_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Feedback</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* Full screen & center form */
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
      max-width: 450px;
      width: 90%;
      box-sizing: border-box;
      text-align: center;
    }

    h2 {
      margin-bottom: 30px;
      color: #333;
      font-size: 28px;
    }

    textarea {
      width: 100%;
      height: 120px;
      padding: 12px 15px;
      margin-bottom: 25px;
      border: 1.8px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      resize: vertical;
      transition: border-color 0.3s;
    }

    textarea:focus {
      outline: none;
      border-color: #007bff;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #555;
      text-align: left;
    }

    input[type="number"] {
      width: 100%;
      padding: 10px 15px;
      margin-bottom: 25px;
      border: 1.8px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.3s;
    }

    input[type="number"]:focus {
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
    <h2>💬 Leave Feedback</h2>
    <form method="post" novalidate>
      <textarea name="message" placeholder="Your feedback..." required></textarea>
      <label for="rating">Rating (1-5)</label>
      <input type="number" name="rating" id="rating" min="1" max="5" required>
      <button type="submit">Send</button>
    </form>
    <a href="customer_dashboard.php">⬅ Back</a>
  </div>
</body>
</html>
