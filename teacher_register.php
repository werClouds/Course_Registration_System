<?php
include 'db_conn.php';

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $dept = $_POST['dept_code'];

    // check if email exists
    $check = $conn->query("SELECT * FROM teachers WHERE email='$email'");

    if ($check->num_rows > 0) {
        $error = "Email already exists!";
    } else {

        $conn->query("
        INSERT INTO teachers (name, email, password, dept_code)
        VALUES ('$name', '$email', '$password', '$dept')
        ");

        header("Location: teacher_login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Register</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f8;
}

.container {
    width: 350px;
    margin: 80px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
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
    background: #27ae60;
    color: white;
    border: none;
}
</style>

</head>

<body>

<div class="container">

<h2>Teacher Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<select name="dept_code" required>
    <option value="">Select Department</option>
    <option value="CSE">CSE</option>
    <option value="EEE">EEE</option>
    <option value="BBA">BBA</option>
    <option value="ENG">ENG</option>
</select>

<button name="register">Register</button>

</form>

<br>

<a href="teacher_login.php">Back to Login</a>

<?php
if (isset($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

</div>

</body>
</html>