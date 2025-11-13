<?php
session_start();
include('db.php');

// ✅ Only Admin can access
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: app.html");
    exit();
}

// 🔁 Handle staff deletion
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND user_type = 'staff'");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_staff.php");
    exit();
}

// 🔁 Handle new staff insertion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = $_POST['name'];
    $contact    = $_POST['contact_no'];
    $username   = $_POST['username'];
    $email      = $_POST['email'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $user_type  = 'staff';

    $stmt = $conn->prepare("INSERT INTO users (name, contact_no, username, email, password, user_type) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $contact, $username, $email, $password, $user_type);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_staff.php");
    exit();
}

// 🧾 Fetch all staff
$staffs = $conn->query("SELECT * FROM users WHERE user_type = 'staff'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Staff</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0; padding: 0;
        }
        .container {
            max-width: 1000px; margin: 50px auto;
            background: white; padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        h2 {
            margin-bottom: 20px;
        }
        table {
            width: 100%; border-collapse: collapse; margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ccc; padding: 10px; text-align: center;
        }
        th {
            background: #007bff; color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .btn-del {
            background: red; color: white;
            padding: 5px 10px;
            border: none; border-radius: 5px;
            cursor: pointer;
        }
        .add-form input, .add-form button {
            padding: 10px; margin: 5px;
        }
        .add-form button {
            background: green; color: white;
            border: none; border-radius: 5px;
            cursor: pointer;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #555; color: white;
            text-decoration: none; border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🧑‍🍳 Manage Staff</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Contact No</th>
            <th>Email</th>
            <th>Username</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $staffs->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['contact_no'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')"><button class="btn-del">Delete</button></a></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>Add New Staff</h3>
    <form method="post" class="add-form">
        <input type="text" name="name" placeholder="Full Name (Mr./Ms.)" required>
        <input type="text" name="contact_no" placeholder="Contact No" maxlength="11" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">➕ Add Staff</button>
    </form>

    <a class="back-btn" href="admin_dashboard.php">⬅ Back to Admin Dashboard</a>
</div>
</body>
</html>
