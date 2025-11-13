<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = $_POST['name'];
    $contact_no = $_POST['contact_no'];
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $email      = $_POST['email'];
    $user_type  = $_POST['user_type']; // 🆕 role

    // Check for existing email/contact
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

    // Insert new user with role
    $stmt = $conn->prepare("INSERT INTO users (name, contact_no, username, password, email, user_type) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $contact_no, $username, $hashedPassword, $email, $user_type);

    if ($stmt->execute()) {
        echo "<div style='color:green;font-weight:bold;'>✅ Registration Successfully</div>
        <script>
            setTimeout(function() {
                window.location.href = 'app.html';
            }, 2000);
        </script>";
    } else {
        echo "❌ Registration failed!";
    }

    $stmt->close();
    $conn->close();
}
?>
