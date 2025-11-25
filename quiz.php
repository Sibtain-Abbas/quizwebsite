<?php
session_start();
include "db.php";

if(!isset($_SESSION['student_id'])){
    header("Location: login.html");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

$subject_id = $_GET['subject'];
$subject_name = $_GET['name'];

// Prevent multiple attempts
$attempt_check = mysqli_query($conn,
    "SELECT * FROM attempts WHERE student_id='$student_id' AND subject_id='$subject_id'"
);

if(mysqli_num_rows($attempt_check) > 0){
    die("
        <h2 style='color:red;text-align:center;margin-top:50px;'>
            ❌ You have already attempted the $subject_name quiz.
        </h2>
        <p style='text-align:center;'>
            <a href='student_dashboard.php' style='color:#4fc3f7;'>Back to Dashboard</a>
        </p>
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $subject_name ?> Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<script>
// Passing PHP values to JS
var student_name = "<?= $student_name ?>";
var student_id = "<?= $student_id ?>";
var subject_name = "<?= $subject_name ?>";
var subject_id = "<?= $subject_id ?>";
</script>

<div class="content" style="margin-left:0;">
    <div class="quiz-wrapper">
        <h2><?= $subject_name ?> Quiz</h2>

        <div id="timer" class="timer-box">Time: 20:00</div>

        <div id="quiz-container"></div>

        <button id="submitBtn" class="submit-btn">Submit Quiz</button>
    </div>
</div>

<!-- RESULT POPUP -->
<div id="resultBox" class="result-box hide">
    <h2>Your Score</h2>
    <p id="scoreText"></p>
    <button onclick="location.href='student_dashboard.php'" class="retry-btn">
        Back to Dashboard
    </button>
</div>

<script src="quiz.js"></script>
</body>
</html>
