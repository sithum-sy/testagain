<?php

// Exercise 1 - Grading System

function getGrade($marks)
{
    if ($marks >= 75) {
        return "A";
    } elseif ($marks >= 60) {
        return "B";
    } elseif ($marks >= 50) {
        return "C";
    } else {
        return "Fail";
    }
}

echo "Marks: 82 → Grade: " . getGrade(82);

// Exercise 2 - Student Marks Analysis

$marks = ["Sithum" => 80, "Kamal" => 65, "Nimal" => 45, "Ravi" => 72];

$highestStudent = array_keys($marks, max($marks))[0];
$highestMark = max($marks);

$average = array_sum($marks) / count($marks);

echo "Highest: $highestStudent with $highestMark marks<br>";
echo "Average Marks: $average";

// Exercise 3 - Palindrome Checker

function isPalindrome($string)
{
    $cleaned = preg_replace("/[^A-Za-z0-9]/", '', strtolower($string));
    return $cleaned === strrev($cleaned);
}
echo isPalindrome("madam") ? "Yes, Palindrome" : "No, Not Palindrome";

// Exercise 4 - Factorial of a Number

function factorial($n)
{
    if ($n === 0) {
        return 1;
    }
    return $n * factorial($n - 1);
}
echo "Factorial of 5: " . factorial(5) . "<br>";

// function factorial($n)
// {
//     if ($n < 0) {
//         return "Factorial not defined for negative numbers";
//     }

//     $result = 1;
//     for ($i = 1; $i <= $n; $i++) {
//         $result *= $i;
//     }
//     return $result;
// }

// echo "Factorial of 5 is: " . factorial(5) . "<br>";
// echo "Factorial of 0 is: " . factorial(0) . "<br>";

// Exercise 5 - Library System Helper

$books = [
    ["title" => "Intro to PHP", "author" => "John", "year" => 2021],
    ["title" => "Web Development", "author" => "Mary", "year" => 2020],
    ["title" => "Data Structures", "author" => "Kamal", "year" => 2022]
];

function searchBook($books, $title)
{
    foreach ($books as $book) {
        if (strtolower($book["title"]) === strtolower($title)) {
            return "Found: " . $book["title"] . " by " . $book["author"] . " (" . $book["year"] . ")";
        }
    }
    return "Book not found.";
}

echo searchBook($books, "Web Development");
