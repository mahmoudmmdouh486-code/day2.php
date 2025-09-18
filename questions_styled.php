<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>PHP Lab Questions Styled</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f7f8;
    margin: 20px;
    padding: 0;
  }
  .question-box {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 15px 20px;
    margin-bottom: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  .question-title {
    font-weight: bold;
    color: #333;
    margin-bottom: 10px;
    font-size: 18px;
  }
</style>
</head>
<body>

<div class="question-box">
  <div class="question-title">1. Declare variables for a student name and grade, then print them.</div>
  <?php
  $studentName = "Ahmed";
  $studentGrade = "A";
  echo "Student Name: $studentName<br>";
  echo "Student Grade: $studentGrade<br>";
  ?>
</div>

<div class="question-box">
  <div class="question-title">2. Define a constant for VAT (14%) and calculate the final price of a product.</div>
  <?php
  define("VAT", 0.14);
  $productPrice = 100;
  $finalPrice = $productPrice + ($productPrice * VAT);
  echo "Final price including VAT: " . $finalPrice . "<br>";
  ?>
</div>

<div class="question-box">
  <div class="question-title">3. Demonstrate the difference between echo and print by displaying two messages.</div>
  <?php
  echo "This is an echo message.<br>";
  print "This is a print message.<br>";
  ?>
</div>

<div class="question-box">
  <div class="question-title">4. Convert a string number of items into an integer using type casting, then calculate how many dozens.</div>
  <?php
  $stringItems = "25";
  $intItems = (int)$stringItems;
  $dozens = intdiv($intItems, 12);
  echo "Number of dozens in $intItems items: $dozens<br>";
  ?>
</div>

<div class="question-box">
  <div class="question-title">5. Apply arithmetic operators: increase a price by 20% then subtract 10.</div>
  <?php
  $price = 50;
  $price = $price * 1.20; // increase by 20%
  $price = $price - 10;   // subtract 10
  echo "Price after increase and subtraction: $price<br>";
  ?>
</div>

<div class="question-box">
  <div class="question-title">6. Check if a given age makes a person eligible to vote (18 or older).</div>
  <?php
  $age = 20;
  if ($age >= 18) {
      echo "Eligible to vote.<br>";
  } else {
      echo "Not eligible to vote.<br>";
  }
  ?>
</div>

<div class="question-box">
  <div class="question-title">7. Check if a number is divisible by 5 using if...else.</div>
  <?php
  $number = 25;
  if ($number % 5 == 0) {
      echo "$number is divisible by 5.<br>";
  } else {
      echo "$number is not divisible by 5.<br>";
  }
  ?>
</div>

<div class="question-box">
  <div class="question-title">8. Based on a student's marks, print 'Excellent', 'Very Good', 'Pass', or 'Fail' using if...elseif...else.</div>
  <?php
  $marks = 85;
  if ($marks >= 90) {
      echo "Excellent<br>";
  } elseif ($marks >= 75) {
      echo "Very Good<br>";
  } elseif ($marks >= 50) {
      echo "Pass<br>";
  } else {
      echo "Fail<br>";
  }
  ?>
</div>

<div class="question-box">
  <div class="question-title">9. Use switch to print how many days a month has based on its name.</div>
  <?php
  $month = "February";
  switch ($month) {
      case "January":
      case "March":
      case "May":
      case "July":
      case "August":
      case "October":
      case "December":
          echo "$month has 31 days.<br>";
          break;
      case "April":
      case "June":
      case "September":
      case "November":
          echo "$month has 30 days.<br>";
          break;
      case "February":
          echo "$month has 28 or 29 days.<br>";
          break;
      default:
          echo "Invalid month name.<br>";
          break;
  }
  ?>
</div>

<div class="question-box">
  <div class="question-title">10. Calculate a bill from three items, add service charge, and print if it is expensive or normal.</div>
  <?php
  $item1 = 30;
  $item2 = 20;
  $item3 = 50;
  $serviceCharge = 0.1; // 10%
  $bill = $item1 + $item2 + $item3;
  $billWithService = $bill + ($bill * $serviceCharge);
  echo "Total bill with service charge: $billWithService<br>";
  if ($billWithService > 100) {
      echo "The bill is expensive.<br>";
  } else {
      echo "The bill is normal.<br>";
  }
  ?>
</div>

</body>
</html>
