<?php
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userName = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Pandit Connect</title>
    <link rel="stylesheet" href="styless.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>Pandit Connect</h2>
        <ul>
            <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="#"><i class="fa fa-calendar-check"></i> My Bookings</a></li>
            <li><a href="#"><i class="fa fa-user"></i> Profile</a></li>
            <li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <header style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Welcome, <?php echo htmlspecialchars($userName); ?>!</h1>
            <div class="user-info">Role: Devotee</div>
        </header>

        <hr>

        <div class="cards">
            <div class="card">
                <h3>Total Bookings</h3>
                <p style="font-size: 24px; font-weight: bold; color: #d35400;">12</p>
            </div>
            <div class="card">
                <h3>Pending Requests</h3>
                <p style="font-size: 24px; font-weight: bold; color: orange;">2</p>
            </div>
            <div class="card">
                <h3>Messages</h3>
                <p style="font-size: 24px; font-weight: bold; color: #27ae60;">5</p>
            </div>
        </div>

        <h3>Recent Bookings</h3>
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Pandit Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Ganesh Puja</td>
                    <td>2023-10-25</td>
                    <td>Pandit Sharma</td>
                    <td style="color: green;">Confirmed</td>
                </tr>
                <tr>
                    <td>Havan</td>
                    <td>2023-11-01</td>
                    <td>Pandit Shastri</td>
                    <td style="color: orange;">Pending</td>
                </tr>
            </tbody>
        </table>
        
        <br>
        <a href="booking_form.html" class="btn">Book New Service</a>
    </div>
</div>

</body>
</html>