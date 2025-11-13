<?php
session_start();
include('db.php');

// Only staff allowed
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: app.html");
    exit();
}

// Fetch all current orders (assuming order_status 'Pending' or 'In Progress')
$orders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC, order_time DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>View Orders - Staff</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        margin: 0; padding: 0;
    }
    .container {
        max-width: 1000px;
        margin: 40px auto;
        background: white;
        padding: 20px 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    h2 {
        margin-bottom: 25px;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
    }
    th {
        background-color: #007bff;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    .back-btn {
        display: inline-block;
        background: #555;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 10px;
    }
</style>
</head>
<body>
<div class="container">
    <h2>📋 Current Customer Orders</h2>

    <?php if ($orders->num_rows > 0): ?>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Contact</th>
            <th>Order Date</th>
            <th>Order Time</th>
            <th>Items</th>
            <th>Status</th>
        </tr>
        <?php while($row = $orders->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['contact_no']) ?></td>
            <td><?= $row['order_date'] ?></td>
            <td><?= date("g:i A", strtotime($row['order_time'])) ?></td>
            <td><?= nl2br(htmlspecialchars($row['items'])) ?></td>
            <td><?= htmlspecialchars($row['order_status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>No current orders found.</p>
    <?php endif; ?>

    <a href="staff_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>
</body>
</html>
