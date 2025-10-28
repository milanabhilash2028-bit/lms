<?php
// Copy this file to db_connect.php and fill with your local settings
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "leave_management";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
