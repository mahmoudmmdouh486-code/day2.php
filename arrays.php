<?php
echo '<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f7f8;
    margin: 20px;
    padding: 0;
  }
  table {
    border-collapse: collapse;
    width: 100%;
    margin-top: 10px;
  }
  th, td {
    border: 1px solid #bbb;
    padding: 8px 12px;
    text-align: left;
  }
  th {
    background-color: #007BFF;
    color: white;
  }
  tr:nth-child(even) {
    background-color: #f9f9f9;
  }
</style>';

// Part 1: Create an indexed array of 5 numbers, calculate and display their sum using a loop.
$numbers = [10, 20, 30, 40, 50];
$sum = 0;
foreach ($numbers as $num) {
    $sum += $num;
}
echo "Sum of numbers: " . $sum . "<br><br>";

// Part 2: Create an associative array of student names and their grades. Print each student with their grade.
$students = [
    "mahmoud" => "A",
    "mmdouh" => "B",
    "mmdouh2" => "A-",
    "ali" => "B+",
    "tamara" => "C",
    "menna" => "D"
];
echo "Student Grades:<br>";
foreach ($students as $name => $grade) {
    echo "$name: $grade<br>";
}
echo "<br>";

// Part 3: Create a 2D array to store 3 students, each with (name, age, grade). Print the array in a table format.
$students2D = [
    ["name" => "mahmoud", "age" => 20, "grade" => "A"],
    ["name" => "mmdouh", "age" => 21, "grade" => "B"],
    ["name" => "ali", "age" => 19, "grade" => "A-"],
    ["name" => "menna", "age" => 22, "grade" => "D"],
    ["name" => "tamara", "age" => 23, "grade" => "C"]
];

echo "<table>";
echo "<tr><th>Name</th><th>Age</th><th>Grade</th></tr>";
foreach ($students2D as $student) {
    echo "<tr>";
    echo "<td>" . $student['name'] . "</td>";
    echo "<td>" . $student['age'] . "</td>";
    echo "<td>" . $student['grade'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
