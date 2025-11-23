<?php

$a = 15;
$b = 4;

echo "Given: \$a = $a, \$b = $b<br><br>\n";
echo "Addition: \$a + \$b = " . ($a + $b) . "<br>\n";
echo "Subtraction: \$a - \$b = " . ($a - $b) . "<br>\n";
echo "Multiplication: \$a * \$b = " . ($a * $b) . "<br>\n";
echo "Division: \$a / \$b = " . ($a / $b) . "<br>\n";
echo "Modulus: \$a % \$b = " . ($a % $b) . "<br>\n";
echo "Exponentiation: \$a ** \$b = " . ($a ** $b) . "<br>\n";

// Real-world example
$price = 100;
$taxRate = 0.08;
$quantity = 3;

$subtotal = $price * $quantity;
$tax = $subtotal * $taxRate;
$total = $subtotal + $tax;

echo "<br><strong>Real-world Example - Shopping Cart:</strong><br>\n";
echo "Price per item: $$price<br>\n";
echo "Quantity: $quantity<br>\n";
echo "Tax rate: " . ($taxRate * 100) . "%<br>\n";
echo "Subtotal: $$subtotal<br>\n";
echo "Tax: $$tax<br>\n";
echo "Total: $$total<br>\n";
