<?php
include 'db_conn.php';

$error = "";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $dept = $_POST['dept_code'];

    // Step 1: check if email already exists
    $check = $conn->query("SELECT * FROM students WHERE email='$email'");

    if ($check->num_rows > 0) {

        $error = "This email is already registered!";

    } else {

        // Step 2: insert new student
        $sql = "INSERT INTO students (name, email, password, dept_code)
                VALUES ('$name', '$email', '$password', '$dept')";

        if ($conn->query($sql) === TRUE) {

            // redirect to login page after success
            header("Location: student_login.php?success=1");
            exit();

        } else {
            $error = "Registration failed. Try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        .container {
            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
            text-align: center;
        }

        input, select {
            width: 90%;
            padding: 8px;
            margin: 8px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Student Registration</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Name" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <!-- Department dropdown from database -->
    <select name="dept_code" required>
        <option value="">Select Department</option>

        <?php
        $result = $conn->query("SELECT * FROM departments");

        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['dept_code']}'>
                    {$row['dept_code']} - {$row['dept_name']}
                  </option>";
        }
        ?>
    </select>

    <button type="submit" name="register">Register</button>

</form>

<!-- Error message -->
<?php
if (!empty($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

<br>

<p>Already have an account? <a href="student_login.php">Login here</a></p>

</div>

</body>
</html>
