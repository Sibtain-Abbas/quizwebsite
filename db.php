<?php
$host = "localhost";
$user = "root";       // default phpMyAdmin user
$pass = "";           // default password is empty
$dbname = "quiz_app";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
