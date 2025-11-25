<?php
session_start();
include "db.php";

if(!isset($_SESSION['teacher'])){
    header("Location: teacher_login.php");
    exit();
}

if(isset($_POST['submit'])){
    $name = $_POST['student_name'];
    $id = $_POST['student_id'];
    $pass = $_POST['password'];
    $class = $_POST['class'];

    $sql = "INSERT INTO students (student_name, student_id, password, class)
            VALUES ('$name', '$id', '$pass', '$class')";

    mysqli_query($conn, $sql);
    $success = "Student Added Successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">

<style>

/* CENTERING CONTAINER */
.center-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 85vh; /* full screen height minus sidebar */
    padding-left: 260px; /* prevent overlap with sidebar */
}

/* Premium Form Wrapper (your original design) */
.form-wrapper {
    width: 600px;
    background: linear-gradient(135deg, rgba(0,255,255,0.12), rgba(255,255,255,0.06));
    padding: 40px;
    border-radius: 25px;
    backdrop-filter: blur(25px);
    border: 1px solid rgba(0,255,255,0.25);
    box-shadow: 0 0 25px rgba(0,255,255,0.3), 0 0 80px rgba(0,255,255,0.15);
    animation: fadeIn 1s ease-out;
    transform-style: preserve-3d;
    transition: 0.4s;
}

.form-wrapper:hover {
    transform: translateY(-8px) rotateX(4deg) rotateY(-3deg);
    box-shadow: 0 25px 50px rgba(0,200,255,0.4);
}

.ex-title {
    font-size: 32px;
    color: #4fc3f7;
    margin-bottom: 20px;
    font-weight: 700;
    text-shadow: 0 0 12px rgba(0,255,255,0.7);
}

.success-box {
    padding: 12px 18px;
    background: rgba(0, 255, 170, 0.25);
    color: #00ffcc;
    border-left: 4px solid #00ffcc;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0 0 15px rgba(0,255,170,0.4);
}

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

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

</style>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="center-wrapper">

    <div class="form-wrapper">

        <h2 class="ex-title">➕ Add New Student</h2>

        <?php if(isset($success)): ?>
            <div class="success-box"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="text" 
                   name="student_name" 
                   class="premium-input" 
                   placeholder="Full Name"
                   required>

            <input type="text" 
                   name="student_id" 
                   class="premium-input" 
                   placeholder="Microsoft Student Email"
                   required>

            <input type="password" 
                   name="password" 
                   class="premium-input" 
                   placeholder="Password"
                   required>

            <input type="text" 
                   name="class" 
                   class="premium-input" 
                   placeholder="Class (e.g., 8th, 9th, 10th)"
                   required>

            <button name="submit" class="premium-btn">Add Student</button>

        </form>

    </div>

</div>

</body>
</html>
