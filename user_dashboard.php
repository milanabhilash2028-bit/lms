<?php
session_start();
include('db_connect.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard | Leave Management</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(120deg, #84fab0, #8fd3f4);
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dashboard-box {
            background: #ffffff;
            width: 450px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .dashboard-box:hover {
            transform: translateY(-5px);
        }

        h2 {
            margin-bottom: 10px;
            color: #333;
        }

        h4 {
            margin-bottom: 30px;
            color: #555;
            font-weight: 400;
        }

        a {
            display: block;
            background: #007bff;
            color: white;
            text-decoration: none;
            padding: 12px 0;
            margin: 12px 0;
            border-radius: 8px;
            transition: background 0.3s ease, transform 0.2s;
            font-weight: 500;
        }

        a:hover {
            background: #0056b3;
            transform: scale(1.03);
        }

        .logout-btn {
            background: #dc3545;
        }

        .logout-btn:hover {
            background: #b52a37;
        }

        footer {
            text-align: center;
            color: #555;
            font-size: 13px;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="dashboard-box">
        <h2>Welcome, <?= htmlspecialchars($user_name) ?> 👋</h2>
        <h4>User Dashboard</h4>

        <a href="apply_leave.php">📝 Apply for Leave</a>
        <a href="view_leave.php">📅 View My Leave History</a>
        <a href="logout.php" class="logout-btn">🚪 Logout</a>

        <footer>
            <p>Leave Management System © 2025</p>
        </footer>
    </div>
</body>
</html>
