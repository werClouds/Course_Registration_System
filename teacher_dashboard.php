<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

$email = $_SESSION['teacher'];

// get teacher info
$teacher = $conn->query("SELECT * FROM teachers WHERE email='$email'");
$t = $teacher->fetch_assoc();
$teacher_id = $t['teacher_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>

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

        .profile {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            text-align: center;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 8px #ddd;
        }

        .card h3 {
            margin: 5px 0;
            color: #2c3e50;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 10px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .logout {
            float: right;
            background: red;
            color: white;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>Teacher Dashboard</h2>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">

    <!-- PROFILE -->
    <div class="profile">
        <h2><?php echo $t['name']; ?></h2>
        <p>Email: <?php echo $t['email']; ?></p>
        <p>Department: <?php echo $t['dept_code']; ?></p>
        <p>Teacher Code: <?php echo $t['teacher_code']; ?></p>
    </div>

    <!-- MY COURSES -->
    <h3 style="margin-top:20px;">My Courses</h3>

    <div class="grid">

        <?php
        $courses = $conn->query("
            SELECT * FROM courses 
            WHERE teacher_id='$teacher_id'
        ");

        if ($courses->num_rows == 0) {
            echo "<p>No courses assigned yet.</p>";
        }

        while($c = $courses->fetch_assoc()) {

            // count students in course
            $count = $conn->query("
                SELECT COUNT(*) as total 
                FROM enrollments 
                WHERE course_id='{$c['course_id']}'
            ")->fetch_assoc()['total'];
        ?>

        <div class="card">
            <h3><?php echo $c['course_code']; ?></h3>
            <p>Credits: <?php echo $c['credits']; ?></p>
            <p>Time: <?php echo $c['time_slot']; ?></p>
            <p><b>Students:</b> <?php echo $count; ?></p>

<a class="btn" href="view_student.php?course_id=<?php echo $c['course_id']; ?>">
    View Student
</a>
        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>