<?php
session_start();
include 'db_conn.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM teachers WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {

        $teacher = $result->fetch_assoc();

        if ($password == $teacher['password']) {

            $_SESSION['teacher'] = $teacher['email'];

            header("Location: teacher_dashboard.php");
            exit();

        } else {
            $error = "Wrong password!";
        }

    } else {
        $error = "Teacher not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Login</title>

<style>
body {
    font-family: Arial;
    background: #f2f2f2;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* CARD */
.box {
    background: white;
    width: 360px;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 12px rgba(0,0,0,0.15);
    text-align: center;
}

h2 {
    margin-bottom: 20px;
    color: #2c3e50;
}

/* INPUTS */
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}

/* BUTTON */
button {
    width: 100%;
    padding: 10px;
    background: #2c3e50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #1f2d3d;
}

.error {
    color: red;
    margin-top: 10px;
}
</style>

</head>

<body>

<div class="box">

    <h2>Teacher Login</h2>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

</div>

</body>
</html>