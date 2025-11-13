<?php
include('db.php');

$name = 'Admin User';
$email = 'admin@email.com';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$user_type = 'admin';

$stmt = $conn->prepare("INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $password, $user_type);
$stmt->execute();

$name = 'Staff User';
$email = 'staff@example.com';
$password = password_hash('staff123', PASSWORD_DEFAULT);
$user_type = 'staff';

$stmt = $conn->prepare("INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $password, $user_type);
$stmt->execute();

$stmt->close();
$conn->close();

echo "Admin and Staff users created successfully!";
?>
