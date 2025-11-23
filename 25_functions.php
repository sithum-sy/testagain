<?php
// Simple function without parameters
function greet()
{
    return "Hello, World!";
}
echo greet() . "<br><br>";

// Function with parameters
function personalizedGreet($name)
{
    return "Hello, " . $name . "!";
}

echo personalizedGreet("Alice") . "<br>";
echo personalizedGreet("Bob") . "<br>";

// Function with default parameters
function makeCoffee($type = "Cappuccino")
{
    return "Making a cup of " . $type . ".";
}
echo makeCoffee() . "<br>";
echo makeCoffee("Espresso") . "<br><br>";

// Function with return value
function add($a, $b)
{
    return $a + $b;
}
$sum = add(5, 10);
echo "The sum of 5 and 10 is: " . $sum . "<br><br>";

// Function with type declarations
function multiply(int $x, int $y): int
{
    return $x * $y;
}
$product = multiply(4, 5);
echo "The product of 4 and 5 is: " . $product . "<br><br>";

// Recursive function
function factorial($n)
{
    if ($n <= 1) {
        return 1;
    } else {
        return $n * factorial($n - 1);
    }
}

echo "The factorial of 5 is: " . factorial(5) . "<br>";
echo "The factorial of 6 is: " . factorial(6) . "<br>";
