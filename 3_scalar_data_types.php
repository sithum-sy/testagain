<?php
// Scalar Data Types in PHP

// 1. Integer
$intVar = 100;
echo "Integer: ";
var_dump($intVar);
echo "<br>";

// 2. Float (Double)
$floatVar = 3.14159;
echo "Float: ";
var_dump($floatVar);
echo "<br>";

// 3. String
$stringVar = "Hello, PHP!";
echo "String: ";
var_dump($stringVar);
echo "<br>";

// 4. Boolean
$boolVarTrue = true;
$boolVarFalse = false;
echo "Boolean (true): ";
var_dump($boolVarTrue);
echo "<br>";
echo "Boolean (false): ";
var_dump($boolVarFalse);
echo "<br>";

// Demonstrating type casting
$castVar = (int)3.99;
echo "Type casting float to int: ";
var_dump($castVar);
echo "<br>";

// Integer in different number systems
$hex = 0x1A; // Hexadecimal
$oct = 012;  // Octal
$bin = 0b1010; // Binary
echo "Hexadecimal 0x1A: ";
var_dump($hex);
echo "<br>";
echo "Octal 012: ";
var_dump($oct);
echo "<br>";
echo "Binary 0b1010: ";
var_dump($bin);
echo "<br>";
echo "<br>";

// Activity 01
echo "Activity 01: ";
echo -3, "\t", 5 - 3, "\t", 5.2 * 3.4,
"\t", 10 / 2, "\t",
10 / 4, "\t", 10 % 3, "\n";
echo "<br>";
echo "<br>";

// Activity 02
$name = 'Alice';
echo "Activity 02: ";

echo 'Single quotes: Hello, $name\n';
echo 'It\'s a sunny day!\\n';
echo "<br>";

echo "Double quotes: Hello, $name\n";
echo "She said, \"Welcome!\"\n";
echo "Tab\tSeparated\n";
// If you run your PHP script in the command line (CLI), \n will create a new line as expected. 
// In browsers, use <br> for line breaks.

echo "<br>";
echo 'How the character sequence \nworks';
echo "A PHP string is represented by \”String\” ";
echo 'Bill spent 5$ for food';
echo "<br>";
echo "<br>";

// Activity 03
echo "Activity 03: ";
echo "True -", true, "<br>";
echo "False -", false, "<br>";
echo "1 > 0 - ", 1 > 0, "<br>";
echo "2 > 5 - ", 2 > 5, "<br>";
echo "0 && true -", 0 && true, "<br>";
echo '"" && true -', "" && true, "<br>";
echo "TRUE > FALSE - ", TRUE > FALSE, "<br>";
echo "TRUE < FALSE - ", TRUE < FALSE, "<br>";
echo "<br>";

// Activity 04
echo "Activity 04: ";
echo "<br>";
echo "10" > 1, "<br>";
echo "-------<br>";

echo "10 items" > 2, "<br>";
echo "items" > 2, "<br>";
var_dump("10 items" > 2);
var_dump("items" > 2);
echo "<br>";

echo "-------<br>";
echo True == 1, "<br>";
echo false == 0, "<br>";
echo TRUE == FALSE, "<br>";
var_dump(TRUE == FALSE);
echo "<br>";

// Activity 05 - 2021-03
echo "Activity 05: ";
$num1 = 1;
$num2 = 2;
echo (($num1 * 2) / 2 == $num1);
echo "<br>";

// Activity 06 - 2021-05
echo "Activity 06: ";
$num1 = 1.5;
$num2 = 3;
$sum = $num1 + $num2;
echo "$sum";
echo "<br>";

// Activity 07 - 2022-01
echo "Activity 07: ";
echo strlen("UCSC BIT!");
echo "<br>";

// Activity 08 - 2022-02
echo "Activity 08: ";
$x = 6;
$y = 25.9;
$z = "BIT";
echo $x, $y, $z;
echo "<br>";

// Activity 09 - 2022-07
echo "Activity 09: ";
$y = 20 + 5 /* + 10 */;
echo $y;
echo "<br>";

// Activity 10 - 2022-10
echo "Activity 10: ";
$x = "BIT";
$y = 'UCSC!';
echo $x . ", " . $y;
echo "<br>";

// Activity 11 - 2022-20
echo "Activity 11: ";
$x = 10;
$y = 20;
$txt = "welcome to UCSC";
echo "Hello! " . $txt . "<br>";
echo $y - $x;
echo "<br>";

// Activity 12: Challenge - Type Juggling, Casting, and Comparisons
echo "<br>Activity 12: ";

$a = "15 apples";
$b = 10;
$c = true;
$d = "0";
$e = 0.0;

// Predict the output before running!
var_dump($a > $b);           // string to int comparison
var_dump((int)$a === $b);    // casting string to int, strict comparison
var_dump($d == false);       // string to boolean comparison
var_dump($e == false);       // float to boolean comparison
var_dump($c + $b . $a);      // boolean + int, then concatenated with string
var_dump($a);
var_dump($a === 15);          // string to int comparison
var_dump((bool)$d);          // casting string to boolean
var_dump((bool)"false");    // non-empty string to boolean
var_dump((bool)"");         // empty string to boolean