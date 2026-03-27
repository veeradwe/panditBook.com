<?php
$conn = new mysqli("localhost", "root", "", "pandit_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Only run when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Safe fetch
    $user_name  = $_POST['user_name'] ?? '';
    $email      = $_POST['email'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $service    = $_POST['service_type'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    $message    = $_POST['message'] ?? '';

    // Validation
    if (empty($user_name) || empty($phone) || empty($service) || empty($event_date)) {
        echo "Please fill all required fields!";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO bookings (user_name, email, phone, service_type, event_date, message) VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssss", $user_name, $email, $phone, $service, $event_date, $message);

    if ($stmt->execute()) {
        echo "Booking Successful 🙏";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();

} else {
    // If someone opens file directly
    echo "Invalid Access!";
}

$conn->close();
?>