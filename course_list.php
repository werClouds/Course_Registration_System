<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$email = $_SESSION['student'];

// get student id
$stu = $conn->query("SELECT * FROM students WHERE email='$email'");
$student = $stu->fetch_assoc();
$student_id = $student['student_id'];

// get courses
$sql = "SELECT * FROM courses";
$courses = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Course List</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    background: #f4f6f8;
}

.header {
    background: #2c3e50;
    color: white;
    padding: 15px;
    text-align: center;
}

.container {
    width: 80%;
    margin: 30px auto;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 10px;
}

.card {
    background: white;
    padding: 12px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.enroll {
    margin-top: 10px;
    width: 100%;
    padding: 8px;
    background: #27ae60;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.enrolled {
    margin-top: 10px;
    width: 100%;
    padding: 8px;
    background: gray;
    color: white;
    border: none;
    border-radius: 5px;
}

.back {
    margin: 15px;
    display: inline-block;
    text-decoration: none;
    background: #2980b9;
    color: white;
    padding: 8px 12px;
    border-radius: 5px;
}
</style>

</head>

<body>

<div class="header">
    <h2>All Courses</h2>
</div>

<a class="back" href="student_dashboard.php">← Back</a>

<div class="container">

<div class="grid">

<?php while($c = $courses->fetch_assoc()) { ?>

<div class="card">

    <b><?php echo $c['course_code']; ?></b><br>
    Credits: <?php echo $c['credits']; ?><br>
    Time: <?php echo $c['time_slot']; ?><br>

    <?php
    // check if already enrolled
    $check = $conn->query("
        SELECT * FROM enrollments 
        WHERE student_id='$student_id' 
        AND course_id='{$c['course_id']}'
    ");

    if ($check->num_rows > 0) {
        echo "<button class='enrolled' disabled>ENROLLED</button>";
    } else {
    ?>

    <form action="enroll.php" method="POST">
        <input type="hidden" name="course_id" value="<?php echo $c['course_id']; ?>">
        <button class="enroll">ENROLL</button>
    </form>

    <?php } ?>

</div>

<?php } ?>

</div>

</div>

</body>
</html>