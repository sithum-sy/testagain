<?php
echo "Increment and Decrement Operators in PHP<br>";
echo "========================================<br><br>";

// 1. Pre-increment Operator (++$var)
echo "1. Pre-increment Operator (++\$var)<br>";
$a = 5;
echo "a = 5<br>";
echo "++a = " . (++$a) . "<br>";
echo "After operation, a = $a<br><br>";

// 2. Post-increment Operator ($var++)
echo "2. Post-increment Operator (\$var++)<br>";
$b = 5;
echo "b = 5<br>";
echo "b++ = " . ($b++) . "<br>";
echo "After operation, b = $b<br><br>";

// 3. Pre-decrement Operator (--$var)
echo "3. Pre-decrement Operator (--\$var)<br>";
$c = 10;
echo "c = 10<br>";
echo "--c = " . (--$c) . "<br>";
echo "After operation, c = $c<br><br>";

// 4. Post-decrement Operator ($var--)
echo "4. Post-decrement Operator (\$var--)<br>";
$d = 10;
echo "d = 10<br>";
echo "d-- = " . ($d--) . "<br>";
echo "After operation, d = $d<br><br>";

// 5. Comparing pre and post increment
echo "5. Comparing Pre and Post Increment<br>";
$x = 5;
$y = 5;
echo "x = 5, y = 5<br>";
$result1 = ++$x;  // pre-increment
$result2 = $y++;  // post-increment
echo "++x returns: $result1, x is now: $x<br>";
echo "y++ returns: $result2, y is now: $y<br><br>";

// 6. Comparing pre and post decrement
echo "6. Comparing Pre and Post Decrement<br>";
$p = 8;
$q = 8;
echo "p = 8, q = 8<br>";
$result3 = --$p;  // pre-decrement
$result4 = $q--;  // post-decrement
echo "--p returns: $result3, p is now: $p<br>";
echo "q-- returns: $result4, q is now: $q<br><br>";

// 7. Using in expressions
echo "7. Using in Expressions<br>";
$i = 10;
$j = 10;
echo "i = 10, j = 10<br>";
$expr1 = $i++ + 5;  // post-increment: uses 10, then increments
$expr2 = ++$j + 5;  // pre-increment: increments first, then uses 11
echo "i++ + 5 = $expr1, i is now: $i<br>";
echo "++j + 5 = $expr2, j is now: $j<br><br>";

// 8. In loop conditions
echo "8. In Loop Conditions<br>";
echo "For loop with i++:<br>";
for ($counter = 1; $counter <= 3; $counter++) {
    echo "Counter: $counter<br>";
}
echo "<br>";

echo "While loop with --count:<br>";
$count = 3;
while ($count > 0) {
    echo "Count: $count<br>";
    $count--;
}
echo "<br>";
