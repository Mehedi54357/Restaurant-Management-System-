<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = $_POST['name'];
    $contact_no = $_POST['contact_no'];
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $email      = $_POST['email'];

    // First, check if email or contact already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR contact_no = ?");
    $stmt->bind_param("ss", $email, $contact_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "❌ Email or Contact Number already exists!";
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (name, contact_no, username, password, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $contact_no, $username, $hashedPassword, $email);

    if ($stmt->execute()) {
    echo "<div style='color:green;font-weight:bold;'>✅ Registration Successfully</div>
    <script>
        setTimeout(function() {
            window.location.href = 'app.html'; // এটা login form-এ ফিরিয়ে দেয়
        }, 2000);
    </script>";
} else {
    echo "❌ Registration failed!";
}


    $stmt->close();
    $conn->close();
}
?>
