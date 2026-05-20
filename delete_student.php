<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$conn->query("DELETE FROM students WHERE id=$id");

header("Location: students.php");
exit();
?>