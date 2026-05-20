<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h1>Admin Dashboard</h1>

        <div class="nav">
            <a class="btn" href="add_student.php">Add Student</a>
            <a class="btn" href="students.php">Student Records</a>
            <a class="btn" href="marks.php">Enter Marks</a>
            <a class="btn" href="result.php">Final Result</a>
            <a class="btn btn-danger" href="logout.php">Logout</a>
        </div>
    </div>
</div>

</body>
</html>