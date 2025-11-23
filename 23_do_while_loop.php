<?php
// Example of do-while loop in PHP
$i = 1;
do {
    echo "Iteration: $i<br>";
    $i++;
} while ($i <= 5);


// Example of do-while loop with break statement in PHP
$i = 1;
do {
    if ($i == 6) {
        break; // Exit the loop when i equals 6
    }
    echo "Number: $i<br>";
    $i++;
} while ($i <= 10);


// Example of do-while loop with continue statement in PHP
$i = 1;
do {
    if ($i % 2 == 0) {
        $i++;
        continue; // Skip even numbers
    }
    echo "Odd Number: $i<br>";
    $i++;
} while ($i <= 10);

// Example of do-while loop with array in PHP
$fruits = ["Apple", "Banana", "Cherry"];
$i = 0;
do {
    echo "Fruit: " . $fruits[$i] . "<br>";
    $i++;
} while ($i < count($fruits));
// Note: The do-while loop will execute the block at least once before checking the condition.
