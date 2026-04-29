<!DOCTYPE html>
<html>
<head>
    <title>Course System</title>

    <style>
        body {
            font-family: Arial;
            text-align: center;
            margin-top: 120px;
            background-color: #f2f2f2;
        }

        .box {
            background: white;
            width: 650px;
            margin: auto;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
        }

        .row {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        button {
            width: 180px;
            padding: 12px;
            font-size: 15px;
            cursor: pointer;
        }

        h1 {
            color: #333;
        }
    </style>
</head>

<body>

<div class="box">

    <h1>Course Registration System</h1>

    <p>Select your role</p>

    <!-- Student row -->
    <div class="row">
        <a href="student_login.php">
            <button>Student Login</button>
        </a>

        <a href="register.php">
            <button>Student Register</button>
        </a>
    </div>

    <br>
    <div class="row">
    <a href="admin_login.php">
        <button>Admin Login</button>
    </a>
</div>
<!-- Teacher row -->
<div class="row">
    <a href="teacher_login.php">
        <button>Teacher Login</button>
    </a>

    <a href="teacher_register.php">
        <button>Teacher Register</button>
    </a>
</div>
    
</body>
</html>