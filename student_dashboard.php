<?php
session_start();
include 'config.php';

if (!isset($_SESSION['student_id'], $_SESSIONP['username'], $_SESSION['password'])) {
    echo "You must log in first.";
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// Fetch attendance
$sql = "SELECT * FROM attendance WHERE student_id = '$student_id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $student_name; ?>!</h2>
<h3>Your Attendance Record</h3>

<table>
    <tr>
        <th>Date Taken</th>
        <th>Status</th>
    </tr>

    <?php 
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['date_taken']."</td>
                    <td>".$row['status']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='2'>No attendance found.</td></tr>";
    }
    ?>

</table>

<br>
<a href="logout.php">Logout</a>

</body>
</html>
