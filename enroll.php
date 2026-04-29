<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$email = $_SESSION['student'];
$course_id = $_POST['course_id'];

/* =========================
   GET STUDENT INFO
========================= */
$stu = $conn->query("SELECT * FROM students WHERE email='$email'");
$student = $stu->fetch_assoc();
$student_id = $student['student_id'];

/* =========================
   GET COURSE INFO
========================= */
$course = $conn->query("SELECT * FROM courses WHERE course_id='$course_id'");
$c = $course->fetch_assoc();

$credits = $c['credits'];
$time_slot = $c['time_slot'];
$max_seats = $c['max_seats'];

/* =========================
   RULE 1: CHECK DUPLICATE ENROLLMENT
========================= */
$check = $conn->query("
    SELECT * FROM enrollments 
    WHERE student_id='$student_id' 
    AND course_id='$course_id'
");

if ($check->num_rows > 0) {
    die("Already enrolled in this course!");
}
/* =========================
   RULE 1.5: SAME COURSE (DIFFERENT SECTION)
========================= */
$check_course = $conn->query("
    SELECT * FROM enrollments e
    JOIN courses c ON e.course_id = c.course_id
    WHERE e.student_id='$student_id'
    AND c.course_code = (
        SELECT course_code FROM courses WHERE course_id='$course_id'
    )
");

if ($check_course->num_rows > 0) {
    die("You already enrolled in this course!");
}

   //RULE 2: CREDIT LIMIT (15 MAX)

$credit = $conn->query("
    SELECT SUM(c.credits) as total
    FROM enrollments e
    JOIN courses c ON e.course_id = c.course_id
    WHERE e.student_id='$student_id'
");

$total_credit = $credit->fetch_assoc()['total'] ?? 0;
if ($total_credit + $credits > 15) {
    echo "<script>
    alert('Credit limit exceeded! Maximum allowed is 15 credits.');
    window.location.href = 'course_list.php';
    </script>";
    exit();
}


/* =========================
   RULE 3: TIME CLASH CHECK
========================= */
$clash = $conn->query("
    SELECT * FROM enrollments e
    JOIN courses c ON e.course_id = c.course_id
    WHERE e.student_id='$student_id'
    AND c.time_slot='$time_slot'
");

if ($clash->num_rows > 0) {
    die("Time clash detected!");
}

/* =========================
   RULE 4: SEAT LIMIT CHECK
========================= */
$seat = $conn->query("
    SELECT COUNT(*) as total 
    FROM enrollments 
    WHERE course_id='$course_id'
");

$seat_count = $seat->fetch_assoc()['total'];

if ($seat_count >= $max_seats) {
    die("Course is FULL!");
}

/* =========================
   FINAL ENROLL
========================= */
$conn->query("
    INSERT INTO enrollments (student_id, course_id)
    VALUES ('$student_id', '$course_id')
");

header("Location: student_dashboard.php");
exit();
?>