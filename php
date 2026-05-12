<?php
session_start();
require_once __DIR__ . "/../model/databaselogic.php";

$students = getAllStudents();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student System</title>
</head>
<body>

<h2>Admin System</h2>

<!-- ADD FORM -->
<form action="/mvc_student_app/controller/requesthandling.php" method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="course" placeholder="Course" required>
    <input type="number" name="year_level" placeholder="Year Level" required>
    <button name="add">Add Student</button>
</form>

<hr>

<!-- TABLE -->
<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Year</th>
    <th>Updates</th>
</tr>

<?php foreach ($students as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>

    <!-- UPDATE FORM INSIDE ROW -->
    <form action="/mvc_student_app/controller/requesthandling.php" method="POST">
        <td>
            <input type="hidden" name="id" value="<?= $s['id'] ?>">
            <?= $s['id'] ?>
        </td>

        <td><input type="text" name="name" value="<?= $s['name'] ?>"></td>
        <td><input type="text" name="course" value="<?= $s['course'] ?>"></td>
        <td><input type="number" name="year_level" value="<?= $s['year_level'] ?>"></td>
    
        <td>
            <button name="update">Update</button>
            <a href="/mvc_student_app/controller/requesthandling.php?Delete=<?= $s['id'] ?>"
            onclick="return confirm('Delete this student?')">
            <button>Delete</button>
            </a>
        </td>
    </form>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
