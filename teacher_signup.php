<?php
session_start();
include "db.php";

if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO teachers(name, username, password)
            VALUES('$name', '$username', '$password')";

    if(mysqli_query($conn, $sql)){
        header("Location: teacher_login.php");
        exit();
    } else {
        $error = "Signup Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Signup</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <h2>Teacher Signup</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="username" placeholder="Choose Username" required>
        <input type="password" name="password" placeholder="Choose Password" required>

        <button type="submit" name="signup">Create Account</button>
    </form>

    <p>Already have an account? <a href="teacher_login.php">Login</a></p>
</div>

</body>
</html>
