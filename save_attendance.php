<?php
include "config.php";

$student_id = $_POST['student_id'];
$status = $_POST['status'];
$date = date("Y-m-d");

$sql = "INSERT INTO attendance (student_id,  status, date_time)
        VALUES ('$student_id', '$status', '$date')";

if (mysqli_query($conn, $sql)) {
    echo "Attendance recorded!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
<br>
<a href="attendance.html">Back</a>