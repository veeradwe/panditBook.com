<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pandit_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Safely get form data
    $name  = $_POST['name'] ?? '';
    $role  = $_POST['role'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';
    $cpass = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($name) || empty($role) || empty($phone) || empty($email) || empty($pass) || empty($cpass)) {
        echo "All fields are required!";
        exit();
    }

    if ($pass !== $cpass) {
        echo "Passwords do not match!";
        exit();
    }

    // Check if user already exists
    $check = $conn->prepare("SELECT id FROM userlogins WHERE email=? OR phone=?");
    $check->bind_param("ss", $email, $phone);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "User already exists!";
        $check->close();
        exit();
    }
    $check->close();

    // Hash password (secure)
    $hashed = password_hash($pass, PASSWORD_DEFAULT);

    // Insert data
    $stmt = $conn->prepare("INSERT INTO userlogins (name, role, phone, email, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $role, $phone, $email, $hashed);

    if ($stmt->execute()) {
        echo "success"; // for AJAX
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Close connection
$conn->close();
?>