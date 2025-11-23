<?php
// Example of while loop in PHP
$i = 1;
while ($i <= 5) {
    echo "Iteration: $i<br>";
    $i++;
}

// Example of while loop with break statement in PHP
$i = 1;
while ($i <= 10) {
    if ($i == 6) {
        break; // Exit the loop when i equals 6
    }
    echo "Number: $i<br>";
    $i++;
}

// Example of while loop with continue statement in PHP
$i = 1;
while ($i <= 10) {
    if ($i % 2 == 0) {
        $i++;
        continue; // Skip even numbers
    }
    echo "Odd Number: $i<br>";
    $i++;
}

// Example of while loop with array in PHP
$fruits = ["Apple", "Banana", "Cherry"];
$i = 0;
while ($i < count($fruits)) {
    echo "Fruit: " . $fruits[$i] . "<br>";
    $i++;
}
