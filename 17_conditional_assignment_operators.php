<?php
echo "Conditional Assignment Operators in PHP<br>";
echo "======================================<br><br>";

// 1. Ternary Operator (? :)
echo "1. Ternary Operator (? :)<br>";
$age = 20;
$status = ($age >= 18) ? "Adult" : "Minor";
echo "age = 20<br>";
echo "(age >= 18) ? 'Adult' : 'Minor' = '$status'<br><br>";

// 2. Ternary with different data types
echo "2. Ternary with Different Data Types<br>";
$score = 85;
$grade = ($score >= 90) ? "A" : (($score >= 80) ? "B" : "C");
echo "score = 85<br>";
echo "Nested ternary result: '$grade'<br><br>";

// 3. Null Coalescing Operator (??) - PHP 7.0+
echo "3. Null Coalescing Operator (??)<br>";
$username = null;
$defaultUser = "guest";
$user = $username ?? $defaultUser;
echo "username = null, defaultUser = 'guest'<br>";
echo "username ?? defaultUser = '$user'<br><br>";

// 4. Null Coalescing with existing value
echo "4. Null Coalescing with Existing Value<br>";
$name = "John";
$defaultName = "Anonymous";
$result = $name ?? $defaultName;
echo "name = 'John', defaultName = 'Anonymous'<br>";
echo "name ?? defaultName = '$result'<br><br>";
