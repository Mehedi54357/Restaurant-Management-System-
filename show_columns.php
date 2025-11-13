<?php
include 'db.php';  // your database connection file

$result = $conn->query("DESCRIBE orders");  // replace 'orders' with your actual table name

if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . "<br>";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
