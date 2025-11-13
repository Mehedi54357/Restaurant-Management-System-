<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "Assignment"; // ✅ তোমার Database Name

$conn = new mysqli($servername, $username, $password, $database);

// Connection check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
