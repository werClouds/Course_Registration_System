<?php
session_start();
include 'db_conn.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // DEBUG SAFE CHECK
    if (!$conn) {
        die("Database connection failed");
    }

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);  // 👈 THIS WILL SHOW REAL ERROR
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $admin = $result->fetch_assoc();

        // SIMPLE VERSION (for now)
        if ($password === $admin['password']) {

            $_SESSION['admin'] = $admin['email'];

            header("Location: admin_dashboard.php");
            exit();

        } else {
            $error = "Wrong password!";
        }

    } else {
        $error = "Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body {
    font-family: Arial;
    background: #f2f2f2;
    text-align: center;
    margin-top: 100px;
}
.box {
    background: white;
    width: 350px;
    margin: auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px gray;
}
input {
    width: 90%;
    padding: 10px;
    margin: 8px 0;
}
button {
    width: 100%;
    padding: 10px;
    background: #2c3e50;
    color: white;
    border: none;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="box">
<h2>Admin Login</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

</div>

</body>
</html>