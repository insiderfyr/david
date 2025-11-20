<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventManager - Home</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #04AA6D;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
            border-radius: 5px;
        }

        .welcome {
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #04AA6D;
        }

        .user-info {
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .btn {
            background-color: #04AA6D;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
            border-radius: 3px;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .btn-danger {
            background-color: #f44336;
        }

        .nav {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>EventManager</h1>
    <p>Welcome to the Event Management System</p>
</div>

<div class="container">
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="user-info">
            <h2>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong></p>
        </div>

        <div class="welcome">
            <h3>Dashboard</h3>
            <p>Welcome to your event management dashboard. You can manage your events here.</p>
        </div>

        <div class="nav">
            <a href="auth/logout.php" class="btn btn-danger">Logout</a>
        </div>
    <?php else: ?>
        <div class="welcome">
            <h1>Welcome to EventManager</h1>
            <p>Please login or register to continue.</p>
        </div>

        <div class="nav">
            <a href="auth/login.php" class="btn">Login</a>
            <a href="auth/register.php" class="btn">Register</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
