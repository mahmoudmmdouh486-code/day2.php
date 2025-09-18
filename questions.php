<?php
// 1. Declare variables for a student name and grade, then print them.
$studentName = "Ahmed";
$studentGrade = "A";
echo "Student Name: $studentName<br>";
echo "Student Grade: $studentGrade<br><br>";

// 2. Define a constant for VAT (14%) and calculate the final price of a product.
define("VAT", 0.14);
$productPrice = 100;
$finalPrice = $productPrice + ($productPrice * VAT);
echo "Final price including VAT: " . $finalPrice . "<br><br>";

// 3. Demonstrate the difference between echo and print by displaying two messages.
echo "This is an echo message.<br>";
print "This is a print message.<br><br>";

// 4. Convert a string number of items into an integer using type casting, then calculate how many dozens.
$stringItems = "25";
$intItems = (int)$stringItems;
$dozens = intdiv($intItems, 12);
echo "Number of dozens in $intItems items: $dozens<br><br>";

// 5. Apply arithmetic operators: increase a price by 20% then subtract 10.
$price = 50;
$price = $price * 1.20; // increase by 20%
$price = $price - 10;   // subtract 10
echo "Price after increase and subtraction: $price<br><br>";

// 6. Check if a given age makes a person eligible to vote (18 or older).
$age = 20;
if ($age >= 18) {
    echo "Eligible to vote.<br><br>";
} else {
    echo "Not eligible to vote.<br><br>";
}

// 7. Check if a number is divisible by 5 using if...else.
$number = 25;
if ($number % 5 == 0) {
    echo "$number is divisible by 5.<br><br>";
} else {
    echo "$number is not divisible by 5.<br><br>";
}

// 8. Based on a student's marks, print 'Excellent', 'Very Good', 'Pass', or 'Fail' using if...elseif...else.
$marks = 85;
if ($marks >= 90) {
    echo "Excellent<br><br>";
} elseif ($marks >= 75) {
    echo "Very Good<br><br>";
} elseif ($marks >= 50) {
    echo "Pass<br><br>";
} else {
    echo "Fail<br><br>";
}

// 9. Use switch to print how many days a month has based on its name.
$month = "February";
switch ($month) {
    case "January":
    case "March":
    case "May":
    case "July":
    case "August":
    case "October":
    case "December":
        echo "$month has 31 days.<br><br>";
        break;
    case "April":
    case "June":
    case "September":
    case "November":
        echo "$month has 30 days.<br><br>";
        break;
    case "February":
        echo "$month has 28 or 29 days.<br><br>";
        break;
    default:
        echo "Invalid month name.<br><br>";
        break;
}

// 10. Calculate a bill from three items, add service charge, and print if it is expensive or normal.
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
