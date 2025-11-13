<?php
session_start();
include('db.php');

// Only staff allowed
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: app.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['new_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];

    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    $stmt->close();

    header("Location: update_status.php?success=1");
    exit();
}

// Fetch all orders
$sql = "SELECT * FROM orders ORDER BY created_at DESC";  // use your correct date column name
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Update Order Status - Staff</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef2f7;
        margin: 0; padding: 0;
    }
    .container {
        max-width: 1000px;
        margin: 40px auto;
        background: white;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    h2 {
        margin-bottom: 25px;
        color: #222;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 12px;
        text-align: center;
    }
    th {
        background-color: #007bff;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #fafafa;
    }
    select, button {
        padding: 7px 12px;
        font-size: 14px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    button {
        background-color: #28a745;
        color: white;
        border: none;
        cursor: pointer;
    }
    button:hover {
        background-color: #218838;
    }
    .msg-success {
        background: #d4edda;
        color: #155724;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #c3e6cb;
    }
    .back-btn {
        display: inline-block;
        background: #555;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
    }
</style>
</head>
<body>
<div class="container">
    <h2>🛠️ Update Order Status</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="msg-success">Order status updated successfully!</div>
    <?php endif; ?>

    <?php if ($orders->num_rows > 0): ?>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Order Date</th>
            <th>Order Time</th>
            <th>Items</th>
            <th>Current Status</th>
            <th>Update Status</th>
        </tr>
        <?php while ($row = $orders->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= $row['order_date'] ?></td>
            <td><?= date("g:i A", strtotime($row['order_time'])) ?></td>
            <td><?= nl2br(htmlspecialchars($row['items'])) ?></td>
            <td><?= htmlspecialchars($row['order_status']) ?></td>
            <td>
                <form method="post" style="margin:0;">
                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                    <select name="new_status" required>
                        <option value="">Select Status</option>
                        <option value="Pending" <?= $row['order_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="In Progress" <?= $row['order_status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="Completed" <?= $row['order_status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="Cancelled" <?= $row['order_status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>No orders found to update.</p>
    <?php endif; ?>

    <a href="staff_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>
</body>
</html>
