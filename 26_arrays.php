<?php

// Arrays in PHP
// ==================
// Indexed Arrays
$fruits = array("Apple", "Banana", "Cherry");
echo "Fruits: " . implode(", ", $fruits) . "<br>";

// Associative Arrays
$person = array("name" => "Alice", "age" => 30, "city" => "New York");
echo "Name: " . $person["name"] . "<br>";
echo "Age: " . $person["age"] . "<br>";
echo "City: " . $person["city"] . "<br>";

// Multidimensional Arrays
$students = array(
    array("name" => "John", "age" => 20),
    array("name" => "Jane", "age" => 22),
    array("name" => "Doe", "age" => 21)
);
foreach ($students as $student) {
    echo "Name: " . $student["name"] . ", Age: " . $student["age"] . "<br>";
}

// Array Functions
$numbers = array(1, 2, 3, 4, 5);
$sum = array_sum($numbers);
echo "Sum of numbers: $sum<br>";

$max = max($numbers);
echo "Max number: $max<br>";

sort($numbers);
echo "Sorted numbers: " . implode(", ", $numbers) . "<br>";

// Count elements in an array
$count = count($fruits);
echo "Number of fruits: $count<br>";

// Check if a value exists in an array
$exists = in_array("Banana", $fruits) ? "Yes" : "No";
echo "Is Banana in fruits? $exists<br>";

// Merge two arrays
$array1 = array("a", "b", "c");
$array2 = array("d", "e", "f");
$merged = array_merge($array1, $array2);

echo "Merged array: " . implode(", ", $merged) . "<br>";

// Remove duplicates from an array
$dupArray = array("a", "b", "a", "c", "b");
$uniqueArray = array_unique($dupArray);
echo "Unique array: " . implode(", ", $uniqueArray) . "<br>";

// Array Non-identity Operator (!==)
$r = [1, 2, 3];
$s = [1, 2, 4];
echo "p = [1, 2, 3]<br>";
echo "q = [1, 2, 4]<br>";
echo "p !== q: " . (($r !== $s) ? "true" : "false") . "<br><br>";
