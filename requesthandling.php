<?php
require_once __DIR__ . "/../model/databaselogic.php";
session_start();

# ADD
if (isset($_POST['add'])) {
    addStudent($_POST['name'], $_POST['course'], $_POST['year_level']);
    header("Location: /mvc_student_app/view/htmltemplates.php");
    exit;
}

# UPDATE
if (isset($_POST['update'])) {

    updateStudent(
        $_POST['id'],
        $_POST['name'],
        $_POST['course'],
        $_POST['year_level']
    );
    header("Location: /mvc_student_app/view/htmltemplates.php");
    exit;
}

# DELETE
if (isset($_GET['delete'])) {
    deleteStudent($_GET['delete']);
    header("Location: /mvc_student_app/view/htmltemplates.php");
    exit;
}
?>