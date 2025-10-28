<?php
include('db_connect.php');

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    mysqli_query($conn, "UPDATE leave_requests SET status='$status' WHERE id=$id");
    header("Location: manage_leaves.php?msg=updated");
    exit;
}
?>
