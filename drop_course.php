<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$email = $_SESSION['student'];
$course_id = $_POST['course_id'];

// get student
$stu = $conn->query("SELECT * FROM students WHERE email='$email'");
$student = $stu->fetch_assoc();
$student_id = $student['student_id'];

// delete enrollment
$conn->query("
DELETE FROM enrollments 
WHERE student_id='$student_id' 
AND course_id='$course_id'
");

header("Location: student_dashboard.php");
exit();
?>