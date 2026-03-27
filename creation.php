<html>
<body>
<?php
$servername="localhost";
$username="root";
$password="";
$dbname="pandit_db";
$conn=new mysqli($servername,$username,$password,$dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql="CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    service_type VARCHAR(100),
    event_date DATE,
    message TEXT,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if($conn->query($sql)==TRUE)
{
	echo"Table add";
}	
else
{
	echo"fail to creat table";
}
$conn->close();
?>
</body>
</html>