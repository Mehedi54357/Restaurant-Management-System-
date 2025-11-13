<?php
session_start();
include('db.php');

// ✅ Only Admin can access
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: app.html");
    exit();
}

// 📦 Fetch all reservations
$reservations = $conn->query("SELECT * FROM reservations ORDER BY reservation_date, reservation_time");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Reservations</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { margin-bottom: 25px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .back-btn {
            padding: 10px 15px;
            background: #555;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📅 All Table Reservations</h2>

    <?php if ($reservations->num_rows > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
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
            <td><?= $row['contact_no'] ?></td>
            <td><?= $row['reservation_date'] ?></td>
            <td><?= date("g:i A", strtotime($row['reservation_time'])) ?></td>
            <td><?= $row['total_people'] ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>No reservations yet.</p>
    <?php endif; ?>

    <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>
</body>
</html>
