<?php
echo "Array Operators in PHP<br>";
echo "=====================<br><br>";

// 1. Array Union Operator (+)
echo "1. Array Union Operator (+)<br>";
$array1 = [1, 2, 3];
$array2 = [4, 5, 6];
$union = $array1 + $array2;
echo "array1 = [1, 2, 3]<br>";
echo "array2 = [4, 5, 6]<br>";
echo "array1 + array2 = [" . implode(", ", $union) . "]<br><br>";

// 2. Array Union with overlapping keys
echo "2. Array Union with Overlapping Keys<br>";
$arr1 = [0 => 'a', 1 => 'b', 2 => 'c'];
$arr2 = [0 => 'x', 1 => 'y', 3 => 'd'];
$result = $arr1 + $arr2;
echo "arr1 = [0 => 'a', 1 => 'b', 2 => 'c']<br>";
echo "arr2 = [0 => 'x', 1 => 'y', 3 => 'd']<br>";
echo "arr1 + arr2 = [";
foreach ($result as $key => $value) {
    echo "$key => '$value'";
    if ($key !== array_key_last($result)) echo ", ";
}
echo "]<br>";
echo "Note: Left array values are kept for duplicate keys<br><br>";

// 3. Array Equality Operator (==)
echo "3. Array Equality Operator (==)<br>";
$a = [1, 2, 3];
$b = [1, 2, 3];
$c = ['1', '2', '3'];
echo "a = [1, 2, 3]<br>";
echo "b = [1, 2, 3]<br>";
echo "c = ['1', '2', '3']<br>";
echo "a == b: " . (($a == $b) ? "true" : "false") . "<br>";
echo "a == c: " . (($a == $c) ? "true" : "false") . " (type coercion)<br><br>";

// 4. Array Identity Operator (===)
echo "4. Array Identity Operator (===)<br>";
$x = [1, 2, 3];
$y = [1, 2, 3];
$z = ['1', '2', '3'];
echo "x = [1, 2, 3]<br>";
echo "y = [1, 2, 3]<br>";
echo "z = ['1', '2', '3']<br>";
echo "x === y: " . (($x === $y) ? "true" : "false") . "<br>";
echo "x === z: " . (($x === $z) ? "true" : "false") . " (strict comparison)<br><br>";

// 5. Array Inequality Operator (!=)
echo "5. Array Inequality Operator (!=)<br>";
$p = [1, 2, 3];
$q = [1, 2, 4];
echo "p = [1, 2, 3]<br>";
echo "q = [1, 2, 4]<br>";
echo "p != q: " . (($p != $q) ? "true" : "false") . "<br><br>";

// 6. Array Non-identity Operator (!==)
echo "6. Array Non-identity Operator (!==)<br>";
$m = [1, 2, 3];
$n = ['1', '2', '3'];
echo "m = [1, 2, 3]<br>";
echo "n = ['1', '2', '3']<br>";
echo "m !== n: " . (($m !== $n) ? "true" : "false") . "<br><br>";
