<?php
// Start session
session_start();

// DB connection
$conn = new mysqli("localhost", "root", "", "pandit_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get data safely
    $login_id = $_POST['login_id'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($login_id) || empty($password)) {
        echo "All fields are required!";
        exit();
    }

    // Prepare query
    $stmt = $conn->prepare("SELECT * FROM userlogins WHERE phone=? OR email=?");

    if (!$stmt) {
        die("Query Error: " . $conn->error);
    }

    $stmt->bind_param("ss", $login_id, $login_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        // Verify password
        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];

            echo "success"; // for redirect

        } else {
            echo "Wrong password!";
        }

    } else {
        echo "User not found!";
    }

    $stmt->close();
}

// Close connection
$conn->close();
?>