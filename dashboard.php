<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Welcome to the Attendance Dashboard</h2>

    <a href="attendance.html">Take Attendance</a><br>
    <a href="add_student.html">Add Student</a><br>
    <a href="student_dashboard.php">View Attendance</a><br>
    <a href="logout.php">Logout</a>
</body>
</html>
