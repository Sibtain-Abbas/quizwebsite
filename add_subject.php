<?php
session_start();
include "db.php";

if(!isset($_SESSION['teacher'])){
    header("Location: teacher_login.php");
    exit();
}

if(isset($_POST['submit'])){
    $subject = $_POST['subject_name'];
    $class = $_POST['class'];

    $sql = "INSERT INTO subjects (subject_name, class)
            VALUES ('$subject', '$class')";

    mysqli_query($conn, $sql);
    $success = "Subject Added Successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Subject</title>
    <link rel="stylesheet" href="style.css">

<style>

/* Center Container */
.center-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 85vh;
    padding-left: 260px; /* Sidebar offset */
}

/* Form Wrapper (Premium Glass-Neon Card) */
.form-wrapper {
    width: 600px;
    padding: 40px;
    background: linear-gradient(135deg, rgba(0,255,255,0.12), rgba(255,255,255,0.06));
    border-radius: 25px;
    backdrop-filter: blur(25px);
    border: 1px solid rgba(0,255,255,0.25);
    box-shadow: 0 0 25px rgba(0,255,255,0.3), 0 0 80px rgba(0,255,255,0.15);
    animation: slideUp 1s ease-out;
    transform-style: preserve-3d;
    transition: 0.4s;
}

.form-wrapper:hover {
    transform: translateY(-8px) rotateX(4deg) rotateY(-3deg);
    box-shadow: 0 25px 50px rgba(0,200,255,0.4);
}

/* Fade-in Animation */
@keyframes slideUp {
    from { opacity:0; transform: translateY(40px); }
    to   { opacity:1; transform: translateY(0); }
}

/* Premium Title */
.ex-title {
    font-size: 32px;
    color: #4fc3f7;
    margin-bottom: 20px;
    font-weight: 700;
    text-shadow: 0 0 12px rgba(0,255,255,0.7);
    letter-spacing: 1px;
}

/* Success Box */
.success-box {
    padding: 12px 18px;
    background: rgba(0,255,170,0.25);
    color: #00ffcc;
    border-left: 4px solid #00ffcc;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0 0 15px rgba(0,255,170,0.4);
}

/* Premium Input */
.premium-input {
    width: 100%;
    padding: 15px;
    margin-bottom: 18px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(0,255,255,0.25);
    border-radius: 10px;
    color: #cfffff;
    font-size: 16px;
    outline: none;
    transition: 0.3s;
    box-shadow: inset 0 0 18px rgba(0,255,255,0.05);
}

.premium-input:focus {
    border-color: cyan;
    background: rgba(0,255,255,0.12);
    box-shadow: 0 0 18px rgba(0,255,255,0.4);
}

/* Premium Button */
.premium-btn {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #00eaff, #0088ff);
    border: none;
    border-radius: 12px;
    color: #00121e;
    font-weight: 700;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 0 20px #00cfffaa;
    transition: 0.3s ease-in-out;
}

.premium-btn:hover {
    background: linear-gradient(135deg, #00ffff, #0099ff);
    transform: translateY(-3px);
    box-shadow: 0 0 45px #00eaffdd;
}

</style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="center-wrapper">

    <div class="form-wrapper">

        <h2 class="ex-title">📘 Add New Subject</h2>

        <?php if(isset($success)): ?>
            <div class="success-box"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="text" 
                   name="subject_name" 
                   class="premium-input" 
                   placeholder="Subject Name"
                   required>

            <input type="text" 
                   name="class" 
                   class="premium-input" 
                   placeholder="Class (e.g., 8th)"
                   required>

            <button name="submit" class="premium-btn">Add Subject</button>

        </form>

    </div>

</div>

</body>
</html>
