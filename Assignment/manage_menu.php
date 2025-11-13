<?php
session_start();
include('db.php');

// ✅ Admin access check
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: app.html");
    exit();
}

// 🗑️ Delete menu item
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM menu WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_menu.php");
    exit();
}

// 📝 Add new menu item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_name']) && isset($_POST['price'])) {
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $stmt = $conn->prepare("INSERT INTO menu (item_name, price) VALUES (?, ?)");
    $stmt->bind_param("sd", $item_name, $price);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_menu.php");
    exit();
}

// 🧾 Fetch menu items
$menus = $conn->query("SELECT * FROM menu");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Menu</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }
        .container {
            width: 90%; max-width: 900px; margin: 50px auto;
            background: white; padding: 30px; border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 { margin-bottom: 20px; }
        table {
            width: 100%; border-collapse: collapse; margin-bottom: 30px;
        }
        th, td {
            padding: 12px; border: 1px solid #ccc; text-align: center;
        }
        th {
            background: #007bff; color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .form-section input, .form-section button {
            padding: 10px; margin: 5px;
        }
        .form-section button {
            background: green; color: white; border: none; border-radius: 5px;
            cursor: pointer;
        }
        .btn-del {
            background: red; color: white; padding: 5px 10px;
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
    <h2>🍽️ Manage Menu Items</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Food Item</th>
            <th>Price (৳)</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $menus->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['item_name']) ?></td>
            <td><?= number_format($row['price'], 2) ?></td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')">
                    <button class="btn-del">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>Add New Menu Item</h3>
    <form method="post" class="form-section">
        <input type="text" name="item_name" placeholder="Food Item Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <button type="submit">➕ Add Item</button>
    </form>

    <a class="back-btn" href="admin_dashboard.php">⬅ Back to Admin Dashboard</a>
</div>
</body>
</html>
