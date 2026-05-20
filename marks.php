<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$students = $conn->query("SELECT * FROM students");

if (isset($_POST['save'])) {
    $student_id = $_POST['student_id'];
    $s1 = $_POST['subject1'];
    $s2 = $_POST['subject2'];
    $s3 = $_POST['subject3'];
    $s4 = $_POST['subject4'];
    $s5 = $_POST['subject5'];

    $total = $s1 + $s2 + $s3 + $s4 + $s5;
    $percentage = $total / 5;

    if ($percentage >= 90) {
        $grade = "A+";
    } elseif ($percentage >= 80) {
        $grade = "A";
    } elseif ($percentage >= 70) {
        $grade = "B";
    } elseif ($percentage >= 60) {
        $grade = "C";
    } elseif ($percentage >= 50) {
        $grade = "D";
    } else {
        $grade = "F";
    }

    $check = $conn->query("SELECT * FROM marks WHERE student_id=$student_id");

    if ($check->num_rows > 0) {
        $sql = "UPDATE marks SET 
                subject1=$s1,
                subject2=$s2,
                subject3=$s3,
                subject4=$s4,
                subject5=$s5,
                total=$total,
                percentage=$percentage,
                grade='$grade'
                WHERE student_id=$student_id";
    } else {
        $sql = "INSERT INTO marks 
                (student_id, subject1, subject2, subject3, subject4, subject5, total, percentage, grade)
                VALUES 
                ($student_id, $s1, $s2, $s3, $s4, $s5, $total, $percentage, '$grade')";
    }

    if ($conn->query($sql)) {
        echo "<script>alert('Marks Saved Successfully'); window.location='result.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enter Marks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Enter Student Marks</h2>

        <form method="POST">
            <select name="student_id" required>
                <option value="">Select Student</option>
                <?php while($row = $students->fetch_assoc()) { ?>
                    <option value="<?= $row['id'] ?>">
                        <?= $row['roll_no'] ?> - <?= $row['name'] ?>
                    </option>
                <?php } ?>
            </select>

            <input type="number" name="subject1" placeholder="Subject 1 Marks" required min="0" max="100">
            <input type="number" name="subject2" placeholder="Subject 2 Marks" required min="0" max="100">
            <input type="number" name="subject3" placeholder="Subject 3 Marks" required min="0" max="100">
            <input type="number" name="subject4" placeholder="Subject 4 Marks" required min="0" max="100">
            <input type="number" name="subject5" placeholder="Subject 5 Marks" required min="0" max="100">

            <button type="submit" name="save">Save Marks</button>
            <a class="btn" href="dashboard.php">Back</a>
        </form>
    </div>
</div>

</body>
</html>