<?php
session_start();
include('db_connect.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

$query = "SELECT * FROM leave_requests WHERE user_id='$user_id' ORDER BY applied_on DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Leave History | Leave Management</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(120deg, #84fab0, #8fd3f4);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .history-box {
            background: #ffffff;
            width: 80%;
            max-width: 900px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #007bff;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background: #f1faff;
        }

        td {
            color: #333;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-weight: 500;
            text-align: center;
        }

        .Approved {
            background: #28a745;
        }

        .Rejected {
            background: #dc3545;
        }

        .Pending {
            background: #ffc107;
            color: #222;
        }

        .back-link {
            margin-top: 20px;
        }

        .back-link a {
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            color: #555;
            font-size: 13px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="history-box">
        <h2>My Leave History - <?= htmlspecialchars($user_name) ?></h2>

        <table>
            <tr>
                <th>Leave Type</th>
                <th>Dates</th>
                <th>Reason</th>
                <th>Status</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['leave_type']) ?></td>
                        <td><?= htmlspecialchars($row['start_date']) ?> → <?= htmlspecialchars($row['end_date']) ?></td>
                        <td><?= htmlspecialchars($row['reason']) ?></td>
                        <td>
                            <span class="status <?= $row['status'] ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="4" style="text-align:center; color:#777;">No leave applications found.</td>
                </tr>
            <?php } ?>
        </table>

        <div class="back-link">
            <a href="user_dashboard.php">← Back to Dashboard</a>
        </div>

        <footer>
            <p>Leave Management System © 2025</p>
        </footer>
    </div>
</body>
</html>
