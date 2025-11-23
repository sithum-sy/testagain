<?php
echo "Comparison Operators in PHP<br>";
echo "===========================<br><br>";

// 1. Equal (==) - Checks if values are equal (with type coercion)
echo "1. Equal Operator (==)<br>";
$a = 5;
$b = "5";
$result = ($a == $b);
echo "a = 5, b = '5'<br>";
echo "a == b: " . ($result ? "true" : "false") . "<br><br>";

// 2. Identical (===) - Checks if values and types are identical
echo "2. Identical Operator (===)<br>";
$c = 5;
$d = "5";
$result = ($c === $d);
echo "c = 5, d = '5'<br>";
echo "c === d: " . ($result ? "true" : "false") . "<br><br>";

// 3. Not Equal (!=) - Checks if values are not equal
echo "3. Not Equal Operator (!=)<br>";
$e = 10;
$f = 5;
$result = ($e != $f);
echo "e = 10, f = 5<br>";
echo "e != f: " . ($result ? "true" : "false") . "<br><br>";

// 4. Not Equal Alternative (<>) - Same as !=
echo "4. Not Equal Alternative Operator (<>)<br>";
$g = 15;
$h = 20;
$result = ($g <> $h);
echo "g = 15, h = 20<br>";
echo "g <> h: " . ($result ? "true" : "false") . "<br><br>";

// 5. Not Identical (!==) - Checks if values or types are not identical
echo "5. Not Identical Operator (!==)<br>";
$i = 7;
$j = "7";
$result = ($i !== $j);
echo "i = 7, j = '7'<br>";
echo "i !== j: " . ($result ? "true" : "false") . "<br><br>";

// 6. Less Than (<)
echo "6. Less Than Operator (<)<br>";
$k = 3;
$l = 8;
$result = ($k < $l);
echo "k = 3, l = 8<br>";
echo "k < l: " . ($result ? "true" : "false") . "<br><br>";

// 7. Greater Than (>)
echo "7. Greater Than Operator (>)<br>";
$m = 12;
$n = 9;
$result = ($m > $n);
echo "m = 12, n = 9<br>";
echo "m > n: " . ($result ? "true" : "false") . "<br><br>";

// 8. Less Than or Equal To (<=)
echo "8. Less Than or Equal To Operator (<=)<br>";
$o = 5;
$p = 5;
$result = ($o <= $p);
echo "o = 5, p = 5<br>";
echo "o <= p: " . ($result ? "true" : "false") . "<br><br>";

// 9. Greater Than or Equal To (>=)
echo "9. Greater Than or Equal To Operator (>=)<br>";
$q = 10;
$r = 7;
$result = ($q >= $r);
echo "q = 10, r = 7<br>";
echo "q >= r: " . ($result ? "true" : "false") . "<br><br>";

// 10. Spaceship Operator (<=>) - Three-way comparison (PHP 7.0+)
echo "10. Spaceship Operator (<=>)<br>";
$s = 5;
$t = 10;
$u = 5;

echo "s = 5, t = 10, u = 5<br>";
echo "s <=> t: " . ($s <=> $t) . " (returns -1 if left is smaller)<br>";
echo "t <=> s: " . ($t <=> $s) . " (returns 1 if left is greater)<br>";
echo "s <=> u: " . ($s <=> $u) . " (returns 0 if both are equal)<br><br>";
