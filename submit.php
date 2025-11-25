<?php
include "db.php";

$student_name = $_POST['student_name'];
$student_id = $_POST['student_id'];
$score = $_POST['score'];
$total = $_POST['total'];

$sql = "INSERT INTO results (student_name, student_id, score, total)
        VALUES ('$student_name', '$student_id', '$score', '$total')";

if(mysqli_query($conn, $sql)){
    echo "success";
} else {
    echo "error";
}
?>
