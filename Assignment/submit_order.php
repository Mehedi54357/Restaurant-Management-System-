<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: app.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected = $_POST['selected'] ?? [];
    $quantities = $_POST['quantity'] ?? [];

    if (count($selected) == 0) {
        echo "<h3>No items selected.</h3><a href='place_order.php'>⬅ Back</a>";
        exit();
    }

    foreach ($selected as $menu_id) {
        $menu_id = intval($menu_id);
        $qty = isset($quantities[$menu_id]) ? intval($quantities[$menu_id]) : 0;

        if ($qty > 0) {
            $stmt = $conn->prepare("INSERT INTO order_items (menu_id, quantity) VALUES (?, ?)");
            $stmt->bind_param("ii", $menu_id, $qty);
            $stmt->execute();
        }
    }

    echo "<h2>✅ Your order has been placed!</h2>";
    echo "<a href='view_menu.php'>⬅ Back to Menu</a>";
}
?>
