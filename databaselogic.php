<?php
require_once __DIR__ . "/../config/databaseconnection.php";

function getAllStudents() {
    global $pdo;

    return $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
}

function addStudent($name, $course, $year_level) {
    global $pdo;

    $stmt = $pdo->prepare("
        INSERT INTO students (name, course, year_level)
        VALUES (:name, :course, :year_level)
    ");

    return $stmt->execute([
        ':name' => $name,
        ':course' => $course,
        ':year_level' => $year_level
    ]);
}

function updateStudent($id, $name, $course, $year_level) {
    global $pdo;

    $stmt = $pdo->prepare("
        UPDATE students
        SET name=:name, course=:course, year_level=:year_level
        WHERE id=:id
    ");

    return $stmt->execute([
        ':id' => $id,
        ':name' => $name,
        ':course' => $course,
        ':year_level' => $year_level
    ]);
}

function deleteStudent($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM students WHERE id=:id");
    return $stmt->execute([':id' => $id]);
}
?>