<?php
session_start();
include 'config.php';
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .navbar { background: #333; color: white; padding: 15px 30px; display: flex; justify-content: space-between; }
        .nav-links a { color: white; margin-left: 20px; text-decoration: none; }
        .container { max-width: 1100px; margin: 40px auto; padding: 20px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div><strong>MyWebsite</strong></div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="contact.php">Contact</a>
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <h1>About Us</h1>
        <p>This is a demo website built with PHP, MySQL, and XAMPP. It includes a full authentication system.</p>
    </div>
</body>
</html>