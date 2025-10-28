<?php
session_start();
include('db_connect.php');

// ✅ Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Leave Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* 🌈 Background and fonts */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #89f7fe 0%, #66a6ff 100%);
            height: 100vh;
        }

        /* 🧱 Container */
        .container {
            width: 85%;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        /* 🏷️ Heading */
        h2 {
            color: #333;
            margin-bottom: 10px;
            font-size: 26px;
        }
        p {
            color: #555;
            font-size: 16px;
            margin-bottom: 30px;
        }

        /* 🔘 Buttons */
        a.button {
            display: inline-block;
            background: #007bff;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 10px;
            font-weight: 500;
            transition: 0.3s;
        }

        a.button:hover {
            background: #0056b3;
            transform: scale(1.05);
        }

        /* ⚙️ Logout button styling */
        .logout {
            background: #dc3545;
        }

        .logout:hover {
            background: #b52a37;
        }

        /* 📦 Cards for dashboard info */
        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }

        .card {
            background: #f9f9f9;
            width: 250px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 20px rgba(0,0,0,0.15);
        }

        .card h3 {
            color: #007bff;
            margin-bottom: 10px;
        }

        .card p {
            color: #444;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Welcome, Admin</h2>
        <p>Manage and monitor all leave applications from here.</p>

        <!-- 🔗 Navigation Buttons -->
        <a href="manage_leaves.php" class="button">Manage Leaves</a>
        <a href="logout.php" class="button logout">Logout</a>

    </div>
</body>
</html>
