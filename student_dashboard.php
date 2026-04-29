<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$email = $_SESSION['student'];

$stu = $conn->query("SELECT * FROM students WHERE email='$email'");
$student = $stu->fetch_assoc();

$student_id = $student['student_id'];

$credit = $conn->query("
SELECT SUM(c.credits) as total
FROM enrollments e
JOIN courses c ON e.course_id = c.course_id
WHERE e.student_id='$student_id'
");

$current_credits = $credit->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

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
    width: 50%;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #ccc;
    text-align: center;
}

button {
    width: 80%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    font-size: 16px;
}

.course-btn {
    background: #27ae60;
    color: white;
}

.my-btn {
    background: #2980b9;
    color: white;
}

.box {
    display: none;
    margin-top: 15px;
    text-align: left;
}

.card {
    padding: 10px;
    border: 1px solid #ddd;
    margin: 5px 0;
    border-radius: 5px;
}
</style>
</head>

<body>

<div class="header">
    <h2>Student Dashboard</h2>
</div>

<div class="container">

    <h3><?php echo $student['name']; ?></h3>

    <p>ID: <?php echo $student['student_id']; ?></p>
    <p>Email: <?php echo $student['email']; ?></p>
    <p>Dept: <?php echo $student['dept_code']; ?></p>
    <p>Credits: <?php echo $current_credits; ?> / 15</p>

    <a href="course_list.php">
        <button class="course-btn">Course List</button>
    </a>

    <button class="my-btn" onclick="toggleCourses()">My Courses</button>

    <div class="box" id="myCourses">

        <?php
        $my_courses = $conn->query("
        SELECT c.course_id, c.course_code, c.credits, c.time_slot
        FROM enrollments e
        JOIN courses c ON e.course_id = c.course_id
        WHERE e.student_id='$student_id'
        ");

        if ($my_courses->num_rows == 0) {
            echo "<p>No courses enrolled yet.</p>";
        }

        while($row = $my_courses->fetch_assoc()) {
        ?>

        <div class="card">
            <b><?php echo $row['course_code']; ?></b><br>
            <?php echo $row['credits']; ?> Credits<br>
            <?php echo $row['time_slot']; ?>

            <form action="drop_course.php" method="POST">
                <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
                <button style="background:red;color:white;padding:5px;margin-top:5px;border:none;width:100%;">
                    DROP
                </button>
            </form>
        </div>

        <?php } ?>

    </div>

</div>

<script>
function toggleCourses() {
    var box = document.getElementById("myCourses");

    if (box.style.display === "block") {
        box.style.display = "none";
    } else {
        box.style.display = "block";
    }
}
</script>

</body>
</html>