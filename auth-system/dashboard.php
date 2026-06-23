<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $created_at);
$stmt->fetch();
$stmt->close();

// Handle profile update
$success = $error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_profile'])) {
        $new_username = trim($_POST['username']);
        $new_email = trim($_POST['email']);
        
        // Check if username/email already taken by others
        $check = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $check->bind_param("ssi", $new_username, $new_email, $user_id);
        $check->execute();
        $check->store_result();
        
        if ($check->num_rows > 0) {
            $error = "Username or email already taken.";
        } else {
            $update = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            $update->bind_param("ssi", $new_username, $new_email, $user_id);
            if ($update->execute()) {
                $_SESSION['username'] = $new_username;
                $success = "Profile updated successfully!";
                $username = $new_username;
                $email = $new_email;
            } else {
                $error = "Failed to update profile.";
            }
        }
    }
    
    // Change password
    if (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($new_password !== $confirm_password) {
            $error = "New passwords do not match.";
        } else {
            // Verify old password
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->bind_result($hashed_password);
            $stmt->fetch();
            
            if (password_verify($old_password, $hashed_password)) {
                $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $update_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update_pass->bind_param("si", $new_hashed, $user_id);
                if ($update_pass->execute()) {
                    $success = "Password changed successfully!";
                } else {
                    $error = "Failed to change password.";
                }
            } else {
                $error = "Incorrect old password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= htmlspecialchars($username) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #f4f7f9;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h1, h2 { color: #333; }
        .nav {
            background: #2196F3;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .nav a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
        }
        .info { 
            background: #f8f9fa; 
            padding: 15px; 
            border-radius: 8px; 
            margin: 20px 0;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 500px;
        }
        input {
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            padding: 12px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
        }
        .btn-primary { background: #2196F3; color: white; }
        .btn-danger { background: #f44336; color: white; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="#">👤 Profile</a>
            <a href="logout.php" style="float:right;">🚪 Logout</a>
        </div>

        <h1>Welcome back, <?= htmlspecialchars($username) ?>! 👋</h1>

        <?php if ($success): ?>
            <p class="success"><?= $success ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <!-- User Info -->
        <div class="info">
            <h2>Your Information</h2>
            <p><strong>Username:</strong> <?= htmlspecialchars($username) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            <p><strong>Member since:</strong> <?= date("F j, Y", strtotime($created_at)) ?></p>
        </div>

        <!-- Update Profile -->
        <h2>Update Profile</h2>
        <form method="POST">
            <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            <button type="submit" name="update_profile" class="btn-primary">Update Profile</button>
        </form>

        <hr style="margin: 30px 0;">

        <!-- Change Password -->
        <h2>Change Password</h2>
        <form method="POST">
            <input type="password" name="old_password" placeholder="Current Password" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit" name="change_password" class="btn-primary">Change Password</button>
        </form>

        <br><br>
        <a href="logout.php" class="btn-danger" style="padding:12px 20px; text-decoration:none; display:inline-block;">Logout</a>
    </div>
</body>
</html>