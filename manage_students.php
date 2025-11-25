<?php
session_start();
include "db.php";
include "sidebar.php";

$students = mysqli_query($conn, "SELECT * FROM students");

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id='$id'");
    header("Location: manage_students.php");
}
?>

<div class="content">
    <h2>Manage Students</h2>

    <table class="results-table">
        <tr>
            <th>Name</th>
            <th>ID</th>
            <th>Class</th>
            <th>Action</th>
        </tr>

        <?php while($row=mysqli_fetch_assoc($students)): ?>
        <tr>
            <td><?= $row['student_name'] ?></td>
            <td><?= $row['student_id'] ?></td>
            <td><?= $row['class'] ?></td>

            <td>
                <a href="edit_student.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                <a href="manage_students.php?delete=<?= $row['id'] ?>" 
                   class="delete-btn"
                   onclick="return confirm('Delete student?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
