
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "attendance_db";
//database connect
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
