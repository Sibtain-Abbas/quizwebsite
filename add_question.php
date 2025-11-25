<?php
session_start();
include "db.php";

if(!isset($_SESSION['teacher'])){
    header("Location: teacher_login.php");
    exit();
}

$subjects = mysqli_query($conn, "SELECT * FROM subjects");

if(isset($_POST['submit'])){
    $sub = $_POST['subject_id'];
    $q = $_POST['question'];
    $o1 = $_POST['option1'];
    $o2 = $_POST['option2'];
    $o3 = $_POST['option3'];
    $o4 = $_POST['option4'];
    $correct = $_POST['correct'];

    $sql = "INSERT INTO questions (subject_id, question, option1, option2, option3, option4, correct_answer)
            VALUES ('$sub','$q','$o1','$o2','$o3','$o4','$correct')";

    mysqli_query($conn, $sql);
    $success = "Question Added Successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Question</title>
    <link rel="stylesheet" href="style.css">

<style>

/* --- CENTER WRAPPER --- */
.center-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 85vh;
    padding-left: 260px; /* to avoid sidebar overlap */
}

/* --- PREMIUM FORM CONTAINER --- */
.form-wrapper {
    width: 700px;
    padding: 40px;
    background: linear-gradient(135deg, rgba(0,255,255,0.12), rgba(255,255,255,0.06));
    border-radius: 25px;
    backdrop-filter: blur(25px);
    border: 1px solid rgba(0,255,255,0.25);
    box-shadow: 0 0 30px rgba(0,255,255,0.3), 0 0 90px rgba(0,255,255,0.15);
    animation: fadeIn 1s ease-out;
    transform-style: preserve-3d;
    transition: 0.4s;
}

.form-wrapper:hover {
    transform: translateY(-10px) rotateX(5deg) rotateY(-4deg);
    box-shadow: 0 25px 50px rgba(0,200,255,0.45);
}

/* Title */
.ex-title {
    font-size: 32px;
    font-weight: 700;
    color: #4fc3f7;
    text-shadow: 0 0 15px cyan;
    margin-bottom: 25px;
}

/* Success box */
.success-box {
    padding: 12px 18px;
    background: rgba(0,255,170,0.25);
    color: #00ffcc;
    border-left: 4px solid #00ffcc;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0 0 15px rgba(0,255,170,0.4);
}

/* --- PREMIUM INPUTS --- */
.premium-input, .premium-select, .premium-textarea {
    width: 100%;
    padding: 15px;
    margin-bottom: 18px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(0,255,255,0.25);
    border-radius: 10px;
    color: #cfffff;
    font-size: 16px;
    outline: none;
    transition: 0.3s;
    box-shadow: inset 0 0 18px rgba(0,255,255,0.05);
}

.premium-input:focus,
.premium-textarea:focus,
.premium-select:focus {
    border-color: cyan;
    background: rgba(0,255,255,0.12);
    box-shadow: 0 0 18px rgba(0,255,255,0.4);
}

/* Textarea height */
.premium-textarea {
    min-height: 110px;
    resize: vertical;
}

/* --- PREMIUM BUTTON --- */
.premium-btn {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #00eaff, #0088ff);
    border: none;
    border-radius: 12px;
    color: #00131e;
    font-weight: 700;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 0 22px #00cfffaa;
    transition: 0.3s;
}

.premium-btn:hover {
    transform: translateY(-3px);
    background: linear-gradient(135deg, #00ffff, #0099ff);
    box-shadow: 0 0 45px #00eaffdd;
}

/* Fade-in animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}

</style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="center-wrapper">

<div class="form-wrapper">

    <h2 class="ex-title">❓ Add New Question</h2>

    <?php if(isset($success)): ?>
        <div class="success-box"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <!-- Subject Dropdown -->
        <select name="subject_id" class="premium-select" required>
            <option disabled selected>Select Subject</option>
            <?php while($row=mysqli_fetch_assoc($subjects)): ?>
                <option value="<?= $row['id'] ?>">
                    <?= $row['subject_name'] ?> (<?= $row['class'] ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <!-- Question Textarea -->
        <textarea name="question" 
                  class="premium-textarea" 
                  placeholder="Enter Question"
                  required></textarea>

        <!-- Options -->
        <input type="text" name="option1" class="premium-input" placeholder="Option 1" required>
        <input type="text" name="option2" class="premium-input" placeholder="Option 2" required>
        <input type="text" name="option3" class="premium-input" placeholder="Option 3" required>
        <input type="text" name="option4" class="premium-input" placeholder="Option 4" required>

        <!-- Correct answer -->
        <input type="number" name="correct" class="premium-input" placeholder="Correct Answer (1-4)" required min="1" max="4">

        <button name="submit" class="premium-btn">Add Question</button>

    </form>

</div>
</div>

</body>
</html>
