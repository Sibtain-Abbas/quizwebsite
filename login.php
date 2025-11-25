<?php
session_start();
include "db.php";

$student_name = $_POST['student_name'];
$student_id = $_POST['student_id'];
$password = $_POST['password'];

$sql = "SELECT * FROM students WHERE student_name='$student_name' AND student_id='$student_id' AND password='$password'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 1){
    $_SESSION['student_name'] = $student_name;
    $_SESSION['student_id'] = $student_id;

    header("Location: index.php");
    exit();
} 
else {
    echo "<h2 style='color:red; text-align:center;'>Invalid Credentials</h2>";
}
?>
