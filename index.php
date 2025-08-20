<?php//echo "This is the index.php file. It serves as the entry point for the application.";// create a php project that is a student management systemecho "<h1>Welcome to the Student Management System!</h1>";// Sample student data$students = [
    ['name' => 'Alice', 'marks' => 85],
    ['name' => 'Bob', 'marks' => 78],
    ['name' => 'Charlie', 'marks' => 92],
];

// Display students and their marks
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Name</th><th>Marks</th></tr>";
foreach ($students as $student) {
    echo "<tr>";
    echo "<td>{$student['name']}</td>";
    echo "<td>{$student['marks']}</td>";
    echo "</tr>";
}
echo "</table>";

?>