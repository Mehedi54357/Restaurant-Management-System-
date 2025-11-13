<?php
session_start();
include('db.php');

// Only staff allowed
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: app.html");
    exit();
}

// Fetch all reservations
$reservations = $conn->query("SELECT * FROM reservations ORDER BY reservation_date ASC, reservation_time ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>View Reservations - Staff</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f9fafb;
        margin: 0; padding: 0;
    }
    .container {
        max-width: 1000px;
        margin: 40px auto;
        background: white;
        padding: 25px 30px;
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
        border: 1px solid #ccc;
        padding: 12px;
        text-align: center;
    }
    th {
        background-color: #007bff;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f0f0f0;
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
    <h2>📅 Reserved Customers</h2>

    <?php if ($reservations->num_rows > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Customer Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Date</th>
            <th>Time</th>
            <th>People</th>
            <th>Message</th>
        </tr>
        <?php while ($row = $reservations->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['contact_no']) ?></td>
            <td><?= $row['reservation_date'] ?></td>
            <td><?= date("g:i A", strtotime($row['reservation_time'])) ?></td>
            <td><?= $row['total_people'] ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>No reservations found.</p>
    <?php endif; ?>

    <a href="staff_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>
</body>
</html>
