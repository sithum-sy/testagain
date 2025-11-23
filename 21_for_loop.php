<?php
// Example of for loop in PHP
for ($i = 1; $i <= 5; $i++) {
    echo "Iteration: $i<br>";
}

// Example of nested for loop in PHP
for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= 2; $j++) {
        echo "Outer loop iteration: $i, Inner loop iteration: $j<br>";
    }
}

// Example of for loop with break statement in PHP
for ($i = 1; $i <= 10; $i++) {
    if ($i == 6) {
        break; // Exit the loop when i equals 6
    }
    echo "Number: $i<br>";
}

// Example of for loop with continue statement in PHP
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        continue; // Skip even numbers
    }
    echo "Odd Number: $i<br>";
}

// Example of for loop with array in PHP
$fruits = ["Apple", "Banana", "Cherry"];
for ($i = 0; $i < count($fruits); $i++) {
    echo "Fruit: " . $fruits[$i] . "<br>";
}
