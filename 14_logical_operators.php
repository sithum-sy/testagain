<?php
echo "Logical Operators in PHP<br>";
echo "========================<br><br>";

// 1. Logical AND (&&) - Both conditions must be true
echo "1. Logical AND Operator (&&)<br>";
$a = true;
$b = true;
$c = false;
echo "a = true, b = true, c = false<br>";
echo "a && b: " . (($a && $b) ? "true" : "false") . "<br>";
echo "a && c: " . (($a && $c) ? "true" : "false") . "<br>";
echo "b && c: " . (($b && $c) ? "true" : "false") . "<br><br>";

// 2. Logical AND (and) - Lower precedence alternative
echo "2. Logical AND Operator (and)<br>";
$x = 5;
$y = 10;
echo "x = 5, y = 10<br>";
echo "(x > 0) and (y > 0): " . ((($x > 0) and ($y > 0)) ? "true" : "false") . "<br>";
echo "(x > 10) and (y > 0): " . ((($x > 10) and ($y > 0)) ? "true" : "false") . "<br><br>";

// 3. Logical OR (||) - At least one condition must be true
echo "3. Logical OR Operator (||)<br>";
$d = true;
$e = false;
$f = false;
echo "d = true, e = false, f = false<br>";
echo "d || e: " . (($d || $e) ? "true" : "false") . "<br>";
echo "e || f: " . (($e || $f) ? "true" : "false") . "<br>";
echo "d || f: " . (($d || $f) ? "true" : "false") . "<br><br>";

// 4. Logical OR (or) - Lower precedence alternative
echo "4. Logical OR Operator (or)<br>";
$p = 0;
$q = 15;
echo "p = 0, q = 15<br>";
echo "(p > 0) or (q > 0): " . ((($p > 0) or ($q > 0)) ? "true" : "false") . "<br>";
echo "(p > 20) or (q > 20): " . ((($p > 20) or ($q > 20)) ? "true" : "false") . "<br><br>";

// 5. Logical NOT (!) - Inverts the boolean value
echo "5. Logical NOT Operator (!)<br>";
$g = true;
$h = false;
echo "g = true, h = false<br>";
echo "!g: " . ((!$g) ? "true" : "false") . "<br>";
echo "!h: " . ((!$h) ? "true" : "false") . "<br>";
echo "!!g: " . ((!!$g) ? "true" : "false") . " (double negation)<br><br>";

// 6. Logical XOR (xor) - Exclusive OR, true if only one condition is true
echo "6. Logical XOR Operator (xor)<br>";
$i = true;
$j = false;
$k = true;
echo "i = true, j = false, k = true<br>";
echo "i xor j: " . (($i xor $j) ? "true" : "false") . "<br>";
echo "i xor k: " . (($i xor $k) ? "true" : "false") . "<br>";
echo "j xor j: " . (($j xor $j) ? "true" : "false") . "<br><br>";
