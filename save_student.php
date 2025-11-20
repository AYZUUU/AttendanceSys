<?php
include "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['student_id'], $_POST['student_name'])) {
        $id = $_POST['student_id'];
        $name = $_POST['student_name'];
        $status = ''; // optional
        $date_time = date("Y-m-d H:i:s"); // current datetime

        $sql = "INSERT INTO students (student_id, student_name, status, date_time) 
                VALUES ('$id', '$name', '$status', '$date_time')";

        if (mysqli_query($conn, $sql)) {
            echo "Student added successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        die("Error: Missing student_id or student_name.");
    }
} else {
    die("Error: Invalid request method.");
}
?>
<br>
<a id="back-button" href="add_student.html">Back</a>