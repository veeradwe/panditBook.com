<html>
<body>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pandit_db";

// 1. Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// 2. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// drop old users
 $sql="DROP users";

// 3. SQL to create table (Fixed the missing closing quote and semicolon)
$sql = "CREATE TABLE userlogins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    role VARCHAR(50),
    phone VARCHAR(20),
    email VARCHAR(100),
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)"; // Added the missing " and ; here

// 4. Execute query
if ($conn->query($sql) === TRUE) {
    echo "Table added successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

// 5. Close connection
$conn->close();
?>
</body>
</html>