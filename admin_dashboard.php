<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body { font-family: Arial; margin:0; background:#f4f6f8; }

.header {
    background:#2c3e50;
    color:white;
    padding:15px;
    text-align:center;
}

.container {
    width:85%;
    margin:30px auto;
}

.grid {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap:15px;
}

.card {
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 0 8px #ccc;
    text-align:center;
}

.logout {
    background:red;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
    float:right;
}

h3 { margin-top:30px; }

table {
    width:100%;
    margin-top:10px;
    border-collapse:collapse;
}

th, td {
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

th {
    background:#2c3e50;
    color:white;
}

button {
    padding:6px 10px;
    border:none;
    cursor:pointer;
}

.add { background:green; color:white; }
.delete { background:red; color:white; }
.edit { background:orange; color:white; }
</style>
</head>

<body>

<div class="header">
    <h2>Admin Dashboard</h2>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">

<!-- ================= STATS ================= -->
<div class="grid">
    <div class="card">
        <h3>Students</h3>
        <?php echo $conn->query("SELECT COUNT(*) t FROM students")->fetch_assoc()['t']; ?>
    </div>

    <div class="card">
        <h3>Teachers</h3>
        <?php echo $conn->query("SELECT COUNT(*) t FROM teachers")->fetch_assoc()['t']; ?>
    </div>

    <div class="card">
        <h3>Courses</h3>
        <?php echo $conn->query("SELECT COUNT(*) t FROM courses")->fetch_assoc()['t']; ?>
    </div>

    <div class="card">
        <h3>Enrollments</h3>
        <?php echo $conn->query("SELECT COUNT(*) t FROM enrollments")->fetch_assoc()['t']; ?>
    </div>
</div>

<!-- ================= ADD COURSE ================= -->
<h3>Add Course</h3>

<form method="POST">
    <input type="text" name="code" placeholder="Course Code" required>
    <input type="number" name="credits" placeholder="Credits" required>
    <input type="text" name="dept" placeholder="Dept Code" required>
    <input type="number" name="teacher" placeholder="Teacher ID" required>
    <input type="text" name="time" placeholder="Time Slot" required>
    <input type="number" name="seat" placeholder="Max Seats" required>
    <button class="add" name="add_course">Add</button>
</form>

<?php
if (isset($_POST['add_course'])) {
    $conn->query("
    INSERT INTO courses(course_code,credits,dept_code,teacher_id,time_slot,max_seats)
    VALUES(
        '{$_POST['code']}',
        '{$_POST['credits']}',
        '{$_POST['dept']}',
        '{$_POST['teacher']}',
        '{$_POST['time']}',
        '{$_POST['seat']}'
    )
    ");
    echo "<p>Course Added!</p>";
}
?>

<!-- ================= COURSES ================= -->
<h3>Courses</h3>

<table>
<tr>
<th>ID</th><th>Code</th><th>Credits</th><th>Dept</th><th>Teacher</th><th>Time</th><th>Action</th>
</tr>

<?php
$courses = $conn->query("SELECT * FROM courses");
while($c = $courses->fetch_assoc()) {
    echo "<tr>
    <td>{$c['course_id']}</td>
    <td>{$c['course_code']}</td>
    <td>{$c['credits']}</td>
    <td>{$c['dept_code']}</td>
    <td>{$c['teacher_id']}</td>
    <td>{$c['time_slot']}</td>
    <td>
        <a href='?delete={$c['course_id']}'><button class='delete'>Delete</button></a>
    </td>
    </tr>";
}
?>
</table>

<?php
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM courses WHERE course_id='$id'");
    header("Location: admin_dashboard.php");
}
?>

<!-- ================= TEACHERS ================= -->
<h3>Teachers</h3>

<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Dept</th>
</tr>

<?php
$t = $conn->query("SELECT * FROM teachers");
while($row = $t->fetch_assoc()) {
    echo "<tr>
    <td>{$row['teacher_id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['dept_code']}</td>
    </tr>";
}
?>
</table>

<!-- ================= ENROLLMENTS ================= -->
<h3>Enrollments</h3>

<table>
<tr>
<th>Student</th><th>Course</th>
</tr>

<?php
$e = $conn->query("
SELECT s.name as student, c.course_code as course
FROM enrollments e
JOIN students s ON e.student_id=s.student_id
JOIN courses c ON e.course_id=c.course_id
");

while($row = $e->fetch_assoc()) {
    echo "<tr>
    <td>{$row['student']}</td>
    <td>{$row['course']}</td>
    </tr>";
}
?>
</table>

</div>

</body>
</html>