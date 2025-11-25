<?php
session_start();
include "db.php";

if(!isset($_SESSION['teacher'])){
    header("Location: teacher_login.php");
    exit();
}

$results = mysqli_query($conn, "SELECT * FROM results ORDER BY quiz_date DESC");

// Fetch subjects for filter dropdown
$subjects = mysqli_query($conn, "SELECT DISTINCT subject_name FROM results");
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Results</title>
    <link rel="stylesheet" href="style.css">

<style>

/* Center Content */
.center-content {
    padding-left: 260px;
    padding-right: 40px;
}

/* Title */
.page-title {
    font-size: 36px;
    color: #4fc3f7;
    text-shadow: 0 0 15px cyan;
    font-weight: 700;
    margin-bottom: 25px;
}

/* Search + Filter Box */
.filter-box {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
}

.search-input, .filter-select {
    padding: 12px 15px;
    width: 280px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(0,255,255,0.25);
    border-radius: 10px;
    color: #cfffff;
    outline: none;
    font-size: 16px;
    transition: 0.3s;
}

.search-input:focus, .filter-select:focus {
    border-color: cyan;
    background: rgba(0,255,255,0.12);
    box-shadow: 0 0 18px rgba(0,255,255,0.4);
}

/* Table Wrapper */
.table-wrapper {
    margin-top: 20px;
    background: rgba(255,255,255,0.05);
    padding: 15px;
    border-radius: 18px;
    box-shadow: 0 0 35px rgba(0,255,255,0.15);
    backdrop-filter: blur(15px);
}

/* Table */
.results-table {
    width: 100%;
    border-collapse: collapse;
    color: #d5f6ff;
    text-shadow: 0 0 8px rgba(0,255,255,0.3);
    overflow: hidden;
}

/* Header Row */
.results-table th {
    padding: 14px;
    background: rgba(0,255,255,0.15);
    font-size: 18px;
    border-bottom: 1px solid rgba(0,255,255,0.4);
    cursor: pointer;
    position: relative;
    backdrop-filter: blur(10px);
}

/* Header Glow on Hover */
.results-table th:hover {
    color: cyan;
    text-shadow: 0 0 15px cyan;
}

/* Table Rows */
.results-table td {
    padding: 14px;
    border-bottom: 1px solid rgba(0,255,255,0.15);
}

/* Row Hover Effect: Blue Beam */
.results-table tr:hover {
    background: linear-gradient(90deg, rgba(0,255,255,0.15), rgba(0,255,255,0.05));
    transform: translateX(5px);
    transition: 0.3s ease;
}

/* Score Highlight */
.score-high {
    color: #00ffaa;
    text-shadow: 0 0 10px #00ffaa;
    font-weight: bold;
}
.score-low {
    color: #ff5e5e;
    text-shadow: 0 0 10px #ff5e5e;
    font-weight: bold;
}

</style>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="center-content">

    <h2 class="page-title">📊 Student Results</h2>

    <!-- Search + Filter -->
    <div class="filter-box">
        <input type="text" id="search" class="search-input" placeholder="Search by student name or ID">

        <select id="subjectFilter" class="filter-select">
            <option value="">Filter by Subject</option>
            <?php while($sub = mysqli_fetch_assoc($subjects)): ?>
                <option value="<?= $sub['subject_name'] ?>"><?= $sub['subject_name'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- Table Wrapper -->
    <div class="table-wrapper">
        <table class="results-table" id="resultsTable">
            <tr>
                <th onclick="sortTable(0)">Student</th>
                <th onclick="sortTable(1)">Student ID</th>
                <th onclick="sortTable(2)">Subject</th>
                <th onclick="sortTable(3)">Score</th>
                <th>Total</th>
                <th onclick="sortTable(5)">Date</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($results)): ?>
            <tr>
                <td><?= $row['student_name'] ?></td>
                <td><?= $row['student_id'] ?></td>
                <td><?= $row['subject_name'] ?></td>

                <!-- Score styling -->
                <td class="<?= ($row['score'] >= ($row['total'] * 0.6)) ? 'score-high' : 'score-low' ?>">
                    <?= $row['score'] ?>
                </td>

                <td><?= $row['total'] ?></td>
                <td><?= $row['quiz_date'] ?></td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

</div>

<!-- JS for Search + Filter + Sorting -->
<script>
/* --------------------
   SEARCH FUNCTION
-------------------- */
document.getElementById("search").addEventListener("keyup", function () {
    let input = this.value.toLowerCase();
    let rows = document.querySelectorAll("#resultsTable tr:not(:first-child)");

    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(input) ? "" : "none";
    });
});

/* --------------------
   SUBJECT FILTER
-------------------- */
document.getElementById("subjectFilter").addEventListener("change", function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#resultsTable tr:not(:first-child)");

    rows.forEach(row => {
        let subject = row.cells[2].textContent.toLowerCase();
        row.style.display = (value === "" || subject === value) ? "" : "none";
    });
});

/* --------------------
   COLUMN SORTING
-------------------- */
function sortTable(colIndex) {
    let table = document.getElementById("resultsTable");
    let rows = Array.from(table.rows).slice(1);
    let asc = table.getAttribute("data-sort") !== "asc";

    rows.sort((rowA, rowB) => {
        let cellA = rowA.cells[colIndex].innerText.toLowerCase();
        let cellB = rowB.cells[colIndex].innerText.toLowerCase();

        return asc ? cellA.localeCompare(cellB) : cellB.localeCompare(cellA);
    });

    rows.forEach(row => table.appendChild(row));

    table.setAttribute("data-sort", asc ? "asc" : "desc");
}

</script>

</body>
</html>
