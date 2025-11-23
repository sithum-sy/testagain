<?php
echo "String Operators in PHP<br>";
echo "======================<br><br>";

// 1. String Concatenation Operator (.)
echo "1. String Concatenation Operator (.)<br>";
$firstName = "John";
$lastName = "Doe";
$fullName = $firstName . " " . $lastName;
echo "firstName = '$firstName', lastName = '$lastName'<br>";
echo "firstName . ' ' . lastName = '$fullName'<br><br>";

// 2. String Concatenation Assignment Operator (.=)
echo "2. String Concatenation Assignment Operator (.=)<br>";
$message = "Hello";
echo "message = '$message'<br>";
$message .= " World";
echo "message .= ' World' → message = '$message'<br>";
$message .= "!";
echo "message .= '!' → message = '$message'<br><br>";

// 3. Multiple concatenations
echo "3. Multiple String Concatenations<br>";
$greeting = "Welcome";
$user = "Alice";
$time = "morning";
$result = $greeting . " " . $user . ", have a great " . $time . "!";
echo "greeting = '$greeting', user = '$user', time = '$time'<br>";
echo "Combined: '$result'<br><br>";

// 4. Concatenation with numbers
echo "4. Concatenation with Numbers<br>";
$name = "Product";
$number = 123;
$price = 99.99;
$description = $name . " #" . $number . " costs $" . $price;
echo "name = '$name', number = $number, price = $price<br>";
echo "Result: '$description'<br><br>";
