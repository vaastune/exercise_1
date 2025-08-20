<?php

function getStudents() {
    $jsonData = file_get_contents(__DIR__ . '/data/students.json');
    return json_decode($jsonData, true);
}

function displayStudents() {
    $students = getStudents();
    if (empty($students)) {
        echo "No students found.";
        return;
    }

    echo "<h1>Student List</h1>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Name</th></tr>";
    foreach ($students as $student) {
        echo "<tr><td>{$student['id']}</td><td>{$student['name']}</td></tr>";
    }
    echo "</table>";
}

displayStudents();

?>