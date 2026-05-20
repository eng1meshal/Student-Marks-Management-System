<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$data = null;

if (isset($_POST['search'])) {
    $roll_no = $_POST['roll_no'];

    $sql = "SELECT students.roll_no, students.name, students.department,
            marks.subject1, marks.subject2, marks.subject3, marks.subject4, marks.subject5,
            marks.total, marks.percentage, marks.grade
            FROM students
            INNER JOIN marks ON students.id = marks.student_id
            WHERE students.roll_no='$roll_no'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        $error = "No result found for this Roll Number";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Final Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Search Student Result</h2>

        <form method="POST">
            <input type="text" name="roll_no" placeholder="Enter Roll Number" required>
            <button type="submit" name="search">Search</button>
            <a class="btn" href="dashboard.php">Back</a>
        </form>

        <?php if(isset($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

        <?php if($data) { ?>
        <table>
            <tr>
                <th>Roll No</th>
                <td><?= $data['roll_no'] ?></td>
            </tr>
            <tr>
                <th>Name</th>
                <td><?= $data['name'] ?></td>
            </tr>
            <tr>
                <th>Department</th>
                <td><?= $data['department'] ?></td>
            </tr>
            <tr>
                <th>Subject 1</th>
                <td><?= $data['subject1'] ?></td>
            </tr>
            <tr>
                <th>Subject 2</th>
                <td><?= $data['subject2'] ?></td>
            </tr>
            <tr>
                <th>Subject 3</th>
                <td><?= $data['subject3'] ?></td>
            </tr>
            <tr>
                <th>Subject 4</th>
                <td><?= $data['subject4'] ?></td>
            </tr>
            <tr>
                <th>Subject 5</th>
                <td><?= $data['subject5'] ?></td>
            </tr>
            <tr>
                <th>Total</th>
                <td><?= $data['total'] ?> / 500</td>
            </tr>
            <tr>
                <th>Percentage</th>
                <td><?= $data['percentage'] ?>%</td>
            </tr>
            <tr>
                <th>Grade</th>
                <td><?= $data['grade'] ?></td>
            </tr>
        </table>
        <?php } ?>
    </div>
</div>

</body>
</html>