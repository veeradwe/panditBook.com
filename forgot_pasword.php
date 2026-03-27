<?php
$conn = new mysqli("localhost", "root", "", "pandit_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$phone = $_POST['phone'] ?? '';
$new_pass = $_POST['new_password'] ?? '';

if (empty($phone) || empty($new_pass)) {
    echo "Fill all fields!";
    exit();
}

$hashed = password_hash($new_pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE userlogins SET password=? WHERE phone=?");
$stmt->bind_param("ss", $hashed, $phone);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo "Password updated successfully!";
} else {
    echo "User not found!";
}

$stmt->close();
$conn->close();
?>