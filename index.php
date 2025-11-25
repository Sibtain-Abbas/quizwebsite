<?php
session_start();
if(!isset($_SESSION['student_name'])){
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Web Engineering Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<script>
    var student_name = "<?php echo $_SESSION['student_name']; ?>";
    var student_id = "<?php echo $_SESSION['student_id']; ?>";
</script>

<div class="main-bg"></div>

<div class="quiz-wrapper">
    <header class="quiz-header">
        <h1>Web Engineering Quiz</h1>
        <p>Welcome, <?php echo $_SESSION['student_name']; ?></p>
    </header>

    <div id="quiz-container"></div>

    <div class="submit-area">
        <button id="submitBtn" class="submit-btn">Submit Quiz</button>
    </div>
</div>

<div id="resultBox" class="result-box hide">
    <h2>Your Score</h2>
    <p id="scoreText"></p>
    <button onclick="location.href='logout.php'" class="retry-btn">Logout</button>
</div>

<script src="quiz.js"></script>
</body>
</html>
