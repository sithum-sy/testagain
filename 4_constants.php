<?php
// PHP Constants Examples and Activities

// 1. Defining a constant using define()
define("SITE_NAME", "UCSC");
echo "SITE_NAME: ", SITE_NAME, "<br>";

// 2. Defining a constant using const 
const PI = 3.14159;
echo "PI: ", PI, "<br>";

// 3. Constants are case-sensitive by default
define("GREETING", "Hello, World!");
echo GREETING, "<br>";

// 4. Magic constants
echo "Current file: ", __FILE__, "<br>";
echo "Current line: ", __LINE__, "<br>";

echo "<hr>";

// Activity 3: Using defined() to check if a constant exists
if (defined("SITE_NAME")) {
    echo "SITE_NAME is defined.<br>";
} else {
    echo "SITE_NAME is not defined.<br>";
}

if (defined("UNIVERSITY")) {
    echo "UNIVERSITY is defined.<br>";
} else {
    echo "UNIVERSITY is not defined.<br>";
}

// Activity 1: Try to change a constant value
define("COUNTRY", "Sri Lanka");
echo "COUNTRY: ", COUNTRY, "<br>";
// Uncommenting the next line will have no effect, constants cannot be changed
// define("COUNTRY", "India");
echo "COUNTRY after re-define attempt: ", COUNTRY, "<br>";

echo "<hr>";

// Activity 2: Use a constant in an expression
define("TAX_RATE", 0.15);
$price = 1000;
$tax = $price * TAX_RATE;
echo "Price: $price, Tax: $tax, Total: ", $price + $tax, "<br>";

echo "<hr>";
