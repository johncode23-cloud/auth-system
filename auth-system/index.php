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
    <title>Home - MyWebsite</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .navbar {
            background: #333;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        .hero {
            background: linear-gradient(135deg, #2196F3, #4CAF50);
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        .container { max-width: 1100px; margin: 0 auto; padding: 20px; }
        .card {
            background: white;
            padding: 25px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        button, .btn {
            padding: 12px 25px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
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

    <div class="hero">
        <h1>Welcome to MyWebsite</h1>
        <p>Your trusted platform for amazing experiences</p>
        <?php if (!$isLoggedIn): ?>
            <a href="signup.php" class="btn" style="font-size:18px; margin-top:20px;">Get Started - It's Free</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn" style="font-size:18px; margin-top:20px;">Go to Dashboard</a>
        <?php endif; ?>
    </div>

    <div class="container">
        <div class="card">
            <h2>Why Choose Us?</h2>
            <p>We provide excellent services with secure user accounts and modern web technologies.</p>
        </div>
    </div>

</body>
</html>