<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

if (!isset($_GET['course_id'])) {
    die("Invalid request!");
}

$course_id = $_GET['course_id'];
$email = $_SESSION['teacher'];

/* ===== Get teacher info ===== */
$teacher = $conn->query("SELECT * FROM teachers WHERE email='$email'")->fetch_assoc();
$teacher_id = $teacher['teacher_id'];

/* ===== Ensure this course belongs to this teacher ===== */
$course = $conn->query("
    SELECT * FROM courses 
    WHERE course_id='$course_id' AND teacher_id='$teacher_id'
");

if ($course->num_rows == 0) {
    die("Unauthorized access!");
}

$c = $course->fetch_assoc();

/* ===== Get enrolled students ===== */
$sql = "
SELECT s.student_id, s.name, s.email, s.dept_code
FROM enrollments e
JOIN students s ON e.student_id = s.student_id
WHERE e.course_id = '$course_id'
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Students</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f8;
    margin: 0;
}

.header {
    background: #2c3e50;
    color: white;
    padding: 15px;
    text-align: center;
}

.container {
    width: 70%;
    margin: 30px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: #2c3e50;
    color: white;
}

.back {
    display: inline-block;
    margin-bottom: 15px;
    text-decoration: none;
    background: #2980b9;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
}
</style>
</head>

<body>

<div class="header">
    <h2><?php echo $c['course_code']; ?> - Students</h2>
</div>

<div class="container">

<a class="back" href="teacher_dashboard.php">← Back</a>

<?php
if ($result->num_rows == 0) {
    echo "<p>No students enrolled.</p>";
} else {
?>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
</tr>

<?php while($s = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $s['student_id']; ?></td>
    <td><?php echo $s['name']; ?></td>
    <td><?php echo $s['email']; ?></td>
    <td><?php echo $s['dept_code']; ?></td>
</tr>
<?php } ?>

</table>

<?php } ?>

</div>

</body>
</html>