<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$student = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $roll_no = $_POST['roll_no'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $sql = "UPDATE students SET 
            roll_no='$roll_no',
            name='$name',
            email='$email',
            phone='$phone',
            department='$department'
            WHERE id=$id";

    if ($conn->query($sql)) {
        echo "<script>alert('Student Updated Successfully'); window.location='students.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Edit Student</h2>

        <form method="POST">
            <input type="text" name="roll_no" value="<?= $student['roll_no'] ?>" required>
            <input type="text" name="name" value="<?= $student['name'] ?>" required>
            <input type="email" name="email" value="<?= $student['email'] ?>">
            <input type="text" name="phone" value="<?= $student['phone'] ?>">
            <input type="text" name="department" value="<?= $student['department'] ?>">
            <button type="submit" name="update">Update</button>
            <a class="btn" href="students.php">Back</a>
        </form>
    </div>
</div>

</body>
</html>