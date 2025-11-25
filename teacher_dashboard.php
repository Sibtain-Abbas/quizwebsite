<?php
session_start();
require "db.php";

if(!isset($_SESSION['teacher'])){
    header("Location: teacher_login.php");
    exit();
}

// Fetch Stats
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM students"))['c'];
$total_subjects = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM subjects"))['c'];
$total_questions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM questions"))['c'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="style.css">

<style>

/* -----------------------------
   UNIVERSAL STYLES + BACKGROUND
-------------------------------- */
body {
    margin: 0;
    background: radial-gradient(circle at top left, #0d1117, #05070c 70%);
    overflow-x: hidden;
}

/* Animated Gradient Background */
body::before {
    content: "";
    position: fixed;
    height: 120%;
    width: 120%;
    top: -10%;
    left: -10%;
    background: linear-gradient(120deg, #00eaff33, #b300ff2a, #00ffbf2c);
    animation: bgMove 12s infinite alternate ease-in-out;
    z-index: -3;
    filter: blur(120px);
}
@keyframes bgMove {
    0%   { transform: translate(-10%, -5%) scale(1); }
    50%  { transform: translate(10%, 10%) scale(1.1); }
    100% { transform: translate(-10%, 15%) scale(1); }
}

/* Floating particles */
.particle {
    position: fixed;
    background: #4fc3f7;
    width: 5px;
    height: 5px;
    border-radius: 50%;
    opacity: 0.6;
    animation: floatUp 12s infinite linear;
}

/* Create 25 random particles */
<?php for($i=0; $i<25; $i++): ?>
.particle:nth-child(<?= $i ?>) {
    left: <?= rand(0, 100); ?>%;
    animation-delay: <?= rand(0, 15); ?>s;
    animation-duration: <?= rand(10, 25); ?>s;
    background: rgba(79,195,247, <?= rand(4,10)/10 ?>);
}
<?php endfor; ?>

@keyframes floatUp {
    from { transform: translateY(110vh); }
    to   { transform: translateY(-20vh); }
}

/* -----------------------------
   SIDEBAR (NEON + GLASS HYBRID)
-------------------------------- */
.sidebar {
    position: fixed;
    width: 260px;
    height: 100vh;
    background: linear-gradient(160deg, rgba(255,255,255,0.14), rgba(0, 153, 255, 0.1));
    backdrop-filter: blur(16px);
    box-shadow: 0 0 30px #00eaff55;
    border-right: 1px solid #00eaff33;
    padding-top: 30px;
    z-index: 10;
}

.sidebar .logo {
    font-size: 30px;
    text-align: center;
    color: #4fc3f7;
    text-shadow: 0 0 12px #00eaff;
    margin-bottom: 35px;
    letter-spacing: 3px;
    font-weight: 700;
}

.sidebar a {
    display: block;
    padding: 16px 30px;
    font-size: 18px;
    color: #dff6ff;
    text-decoration: none;
    margin-bottom: 10px;
    position: relative;
    overflow: hidden;
    transition: 0.4s;
}

.sidebar a:hover {
    color: cyan;
    text-shadow: 0 0 12px cyan;
    transform: translateX(4px);
}

.sidebar a.active {
    background: linear-gradient(90deg, #00eaff22, #00bfff33);
    border-left: 4px solid cyan;
}

/* Ripple Effect */
.sidebar a::after {
    content: "";
    position: absolute;
    width: 12px;
    height: 12px;
    background: cyan;
    border-radius: 50%;
    left: -20px;
    opacity: 0;
    top: 50%;
    transform: translateY(-50%);
    transition: 0.4s;
}

.sidebar a:hover::after {
    opacity: 1;
    left: 12px;
}

/* -----------------------------
   MAIN CONTENT
-------------------------------- */
.content {
    margin-left: 280px;
    padding: 40px 55px;
    color: white;
}

/* Dashboard Title */
.dashboard-title {
    font-size: 45px;
    font-weight: 800;
    text-shadow: 0 0 12px #4fc3f7;
}
.highlight {
    color: #4fc3f7;
    text-shadow: 0 0 25px #00eaff;
}

.subtitle {
    font-size: 18px;
    opacity: 0.8;
    margin-top: 6px;
}

/* -----------------------------
   3D Floating Stat Cards
-------------------------------- */
.stat-section {
    display: flex;
    gap: 25px;
    margin-top: 40px;
}

.stat-card {
    flex: 1;
    padding: 35px;
    background: rgba(255,255,255,0.10);
    border-radius: 25px;
    backdrop-filter: blur(25px);
    border: 1px solid #4fc3f733;
    box-shadow: 0 10px 35px rgba(0,255,255,0.2);
    transform-style: preserve-3d;
    transition: 0.4s ease;
}

.stat-card:hover {
    transform: translateY(-12px) rotateX(6deg) rotateY(3deg);
    box-shadow: 0 25px 45px rgba(79,195,247,0.45);
}

.stat-number {
    font-size: 58px;
    font-weight: bold;
    color: cyan;
    text-shadow: 0 0 15px cyan;
}

.stat-label {
    margin-top: 12px;
    font-size: 20px;
    opacity: 0.9;
}

/* -----------------------------
   CHART CONTAINER
-------------------------------- */
.chart-box {
    margin-top: 55px;
    background: radial-gradient(circle at top right, rgba(0,153,255,0.15), rgba(255,255,255,0.08));
    padding: 35px;
    border-radius: 25px;
    border: 1px solid #00eaff33;
    backdrop-filter: blur(20px);
    box-shadow: 0 10px 45px rgba(0,255,255,0.25);
    animation: fadeIn 1.3s ease;
}

.chart-title {
    font-size: 30px;
    color: #4fc3f7;
    text-shadow: 0 0 12px #00eaff;
    margin-bottom: 20px;
}

@keyframes fadeIn {
    from { opacity:0; transform: translateY(20px); }
    to   { opacity:1; transform: translateY(0); }
}

</style>
</head>

<body>

<!-- Floating Particle Elements -->
<?php for($i=0; $i<25; $i++): ?>
<div class="particle"></div>
<?php endfor; ?>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2 class="logo">ADMIN</h2>

    <a href="teacher_dashboard.php" class="active">📊 Dashboard</a>
    <a href="add_student.php">👨‍🎓 Add Student</a>
    <a href="add_subject.php">📚 Add Subject</a>
    <a href="add_question.php">❓ Add Question</a>
    <a href="view_results.php">📑 View Results</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">

    <h1 class="dashboard-title">Welcome, <span class="highlight"><?php echo $_SESSION['teacher']; ?></span></h1>
    <p class="subtitle">Your command center for full control of student assessments.</p>

    <!-- Stat Cards -->
    <div class="stat-section">
        <div class="stat-card">
            <div class="stat-number"><?= $total_students ?></div>
            <div class="stat-label">Students</div>
        </div>

        <div class="stat-card">
            <div class="stat-number"><?= $total_subjects ?></div>
            <div class="stat-label">Subjects</div>
        </div>

        <div class="stat-card">
            <div class="stat-number"><?= $total_questions ?></div>
            <div class="stat-label">Questions</div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="chart-box">
        <h2 class="chart-title">Performance Analytics</h2>
        <canvas id="resultsChart" height="220"></canvas>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
fetch('chart_data.php')
    .then(res => res.json())
    .then(data => {

        new Chart(document.getElementById('resultsChart'), {
            type: 'bar',
            data: {
                labels: data.subjects,
                datasets: [{
                    label: 'Average Scores',
                    data: data.averages,
                    backgroundColor: [
                        'rgba(0,255,255,0.7)',
                        'rgba(255,99,132,0.7)',
                        'rgba(255,206,86,0.7)',
                        'rgba(75,192,192,0.7)',
                        'rgba(153,102,255,0.7)'
                    ],
                    borderColor: "#fff",
                    borderWidth: 2,
                    borderRadius: 15,
                    hoverBorderWidth: 4,
                    hoverBorderColor: "cyan",
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        ticks: { color: "#fff" },
                        grid: { color: "rgba(255,255,255,0.12)" }
                    },
                    x: {
                        ticks: { color: "#fff" },
                        grid: { color: "rgba(255,255,255,0.05)" }
                    }
                },
                plugins: {
                    legend: {
                        labels: { color: "#fff", font: { size: 16 } }
                    }
                }
            }
        });

    });
</script>

</body>
</html>
