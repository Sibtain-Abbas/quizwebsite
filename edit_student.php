<?php
session_start();
include "db.php";
include "sidebar.php";

$id = $_GET['id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$id'"));

if(isset($_POST['update'])){
    $name = $_POST['student_name'];
    $sid = $_POST['student_id'];
    $pass = $_POST['password'];
    $class = $_POST['class'];

    mysqli_query($conn, "UPDATE students SET 
        student_name='$name',
        student_id='$sid',
        password='$pass',
        class='$class'
        WHERE id='$id'");

    header("Location: manage_students.php");
}
?>

<div class="content">
    <h2>Edit Student</h2>

    <form method="POST" class="form-box">
        <input type="text" name="student_name" value="<?= $student['student_name'] ?>" required>
        <input type="text" name="student_id" value="<?= $student['student_id'] ?>" required>
        <input type="text" name="password" value="<?= $student['password'] ?>" required>
        <input type="text" name="class" value="<?= $student['class'] ?>" required>

        <button name="update">Update</button>
    </form>
</div>
