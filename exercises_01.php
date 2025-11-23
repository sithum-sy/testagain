<?php

// Exercise 1 - Student Grading System (with Arrays)

$marks = [85, 72, 40, 90, 55];

foreach ($marks as $mark) {
    if ($mark >= 75) {
        echo "$mark → A<br>";
    } elseif ($mark >= 65) {
        echo "$mark → B<br>";
    } elseif ($mark >= 50) {
        echo "$mark → C<br>";
    } else {
        echo "$mark → Fail<br>";
    }
}

// Exercise 2 - Multiplication Table (using for loop)

$number = 7;
echo "Multiplication Table for $number:<br>";
for ($i = 1; $i <= 12; $i++) {
    echo "$number x $i = " . ($number * $i) . "<br>";
}

// Exercise 3 - FizzBuzz with a Twist

for ($i = 1; $i <= 50; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "FizzBuzz<br>";
    } elseif ($i % 3 == 0) {
        echo "Fizz<br>";
    } elseif ($i % 5 == 0) {
        echo "Buzz<br>";
    } else {
        echo "$i<br>";
    }
}

// Exercise 4 - Prime Number Checker

$num = 29;
$isPrime = true;

for ($i = 2; $i <= sqrt($num); $i++) {
    if ($num % $i == 0) {
        $isPrime = false;
        break;
    }
}
echo $isPrime ? "$num is Prime" : "$num is Not Prime";
