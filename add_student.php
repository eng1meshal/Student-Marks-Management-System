<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['add'])) {
    $roll_no = $_POST['roll_no'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $sql = "INSERT INTO students (roll_no, name, email, phone, department)
            VALUES ('$roll_no', '$name', '$email', '$phone', '$department')";

    if ($conn->query($sql)) {
        echo "<script>alert('Student Added Successfully'); window.location='students.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Add Student</h2>

        <form method="POST">
            <input type="text" name="roll_no" placeholder="Roll Number" required>
            <input type="text" name="name" placeholder="Student Name" required>
            <input type="email" name="email" placeholder="Email">
            <input type="text" name="phone" placeholder="Phone Number">
            <input type="text" name="department" placeholder="Department">
            <button type="submit" name="add">Add Student</button>
            <a class="btn" href="dashboard.php">Back</a>
        </form>
    </div>
</div>

</body>
</html>