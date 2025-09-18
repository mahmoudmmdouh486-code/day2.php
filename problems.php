<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>PHP Problems Output</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f7f8;
    margin: 20px;
    padding: 0;
  }
  .problem-box {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 15px 20px;
    margin-bottom: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  .problem-title {
    font-weight: bold;
    color: #333;
    margin-bottom: 10px;
    font-size: 18px;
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
</style>
</head>
<body>
<div class="problem-box">
  <div class="problem-title">Problem 1 – Arithmetic & Assignment Operators</div>
  <?php
  $bookPrice = 120;
  $deliveryFee = 20;
  $discount = 0.10;
  $finalPrice = ($bookPrice + $deliveryFee) * (1 - $discount);
  echo "Final price: " . $finalPrice . " EGP";
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 2 – Comparison & Logical Operators</div>
  <?php
  $grade = 75;
  $result = ($grade >= 50) ? "Pass" : "Fail";
  echo "Grade $grade is $result";
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 3 – String Operators</div>
  <?php
  $name1 = 'Omar';
  $name2 = 'Ali';
  $message = 'Welcome ' . $name1 . ' ' . $name2 . ' to PHP class.';
  echo $message;
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 4 – Increment/Decrement Operators</div>
  <?php
  $count = 5;
  while ($count >= 1) {
      echo $count . " ";
      $count--;
  }
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 5 – If Statement</div>
  <?php
  $number = 4;
  if ($number % 2 == 0) {
      echo "$number is even";
  }
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 6 – If Elseif Else</div>
  <?php
  $marks = 85;
  if ($marks >= 90) {
      echo "Excellent";
  } elseif ($marks >= 75) {
      echo "Very Good";
  } elseif ($marks >= 50) {
      echo "Pass";
  } else {
      echo "Fail";
  }
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 7 – Switch Statement</div>
  <?php
  $dayNumber = 3;
  switch ($dayNumber) {
      case 1: echo "Monday"; break;
      case 2: echo "Tuesday"; break;
      case 3: echo "Wednesday"; break;
      case 4: echo "Thursday"; break;
      case 5: echo "Friday"; break;
      case 6: echo "Saturday"; break;
      case 7: echo "Sunday"; break;
      default: echo "Invalid day";
  }
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 8 – While Loop</div>
  <?php
  $i = 2;
  while ($i <= 20) {
      echo $i . " ";
      $i += 2;
  }
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 9 – Do While Loop</div>
  <?php
  $target = 3;
  $guess = 1; // Example guess
  do {
      echo "Guessing $guess<br>";
      if ($guess == $target) {
          echo "Correct!<br>";
          break;
      }
      $guess++;
  } while ($guess <= 5);
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 10 – For Loop factorial (wait, it says factorial but then multiplication table, probably multiplication table)</div>
  <?php
  for ($i = 1; $i <= 10; $i++) {
      echo "5 * $i = " . (5 * $i) . "<br>";
  }
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 11 – Foreach & Arrays</div>
  <?php
  $students = ["Omar", "Ali", "Sara", "Ahmed", "Lina"];
  foreach ($students as $student) {
      echo $student . "<br>";
  }
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 12 – Superglobals</div>
  <?php
  // $_GET example
  if (isset($_GET['name'])) {
      echo "Welcome " . $_GET['name'] . "<br>";
  } else {
      echo "No name provided in GET<br>";
  }

  // $_POST example (for form)
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $username = $_POST['username'];
      $password = $_POST['password'];
      echo "Login: $username / $password<br>";
  }

  // $_SERVER
  echo "Script name: " . $_SERVER['SCRIPT_NAME'] . "<br>";

  // $_SESSION
  if (!isset($_SESSION['username'])) {
      $_SESSION['username'] = 'Omar';
  }
  echo "Session username: " . $_SESSION['username'] . "<br>";

  // $_COOKIE
  if (!isset($_COOKIE['bgcolor'])) {
      setcookie('bgcolor', 'blue', time() + 3600);
      echo "Cookie set<br>";
  } else {
      echo "Preferred background color: " . $_COOKIE['bgcolor'] . "<br>";
  }
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 13 – Date & Time Functions</div>
  <?php
  echo "Today’s date: " . date('Y-m-d') . "<br>";
  echo "Current time: " . date('H:i:s') . "<br>";
  $newDate = date('Y-m-d', strtotime('+7 days'));
  echo "Date after 7 days: " . $newDate . "<br>";
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 14 – User-Defined Function</div>
  <?php
  function calculateArea($radius) {
      return pi() * $radius * $radius;
  }
  $area = calculateArea(5);
  echo "Area of circle with radius 5: " . $area . "<br>";
  ?>
</div>

<div class="problem-box">
  <div class="problem-title">Problem 15 – Built-in Functions</div>
  <?php
  $string = "Hello World";
  echo "String length: " . strlen($string) . "<br>";
  echo "Uppercase: " . strtoupper($string) . "<br>";
  $number = 3.678;
  echo "Rounded to 2 decimals: " . round($number, 2) . "<br>";
  ?>
</div>
</body>
</html>
