<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .navbar { background: #333; color: white; padding: 15px 30px; display: flex; justify-content: space-between; }
        .container { max-width: 1100px; margin: 40px auto; padding: 20px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div><strong>MyWebsite</strong></div>
        <div>
            <a href="index.php" style="color:white; margin:0 15px;">Home</a>
            <a href="dashboard.php" style="color:white; margin:0 15px;">Dashboard</a>
            <a href="logout.php" style="color:red;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h1>Our Services (Members Only)</h1>
        <p>Welcome <?= htmlspecialchars($_SESSION['username']) ?>! Here are our premium services.</p>
        <!-- Add your services here -->
    </div>
</body>
</html>