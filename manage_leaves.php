<?php
session_start();
include('db_connect.php');

if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$query = "SELECT leave_requests.*, users.name 
          FROM leave_requests 
          JOIN users ON leave_requests.user_id = users.id
          ORDER BY applied_on DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Leave Requests</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }
        .container {
            width: 90%;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .btn {
            text-decoration: none;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .approve {
            background-color: #28a745;
        }
        .reject {
            background-color: #dc3545;
        }
        .approve:hover {
            background-color: #218838;
        }
        .reject:hover {
            background-color: #c82333;
        }
        .back-btn {
            display: inline-block;
            background: #6c757d;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
<div class="container">
    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    <h2>Manage Leave Requests</h2>
    <table>
        <tr>
            <th>User</th>
            <th>Leave Type</th>
            <th>Dates</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['leave_type']) ?></td>
            <td><?= htmlspecialchars($row['start_date']) ?> to <?= htmlspecialchars($row['end_date']) ?></td>
            <td><?= htmlspecialchars($row['reason']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
                <a href="update_leave.php?id=<?= $row['id'] ?>&status=Approved" class="btn approve">Approve</a>
                <a href="update_leave.php?id=<?= $row['id'] ?>&status=Rejected" class="btn reject">Reject</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
