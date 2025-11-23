<?php

/**
 * PHP VARIABLES 
 */

// String variables
$studentName = "John Doe";
$course = "Information Technology";
$university = 'Tech University';

// Numeric variables
$age = 21;
$gpa = 3.75;
$studentID = 20230001;

// Boolean variables
$isEnrolled = true;
$hasScholarship = false;

// Display the variables
echo "Student Name: $studentName<br>\n";
echo "Course: $course<br>\n";
echo "University: $university<br>\n";
echo "Age: $age<br>\n";
echo "GPA: $gpa<br>\n";
echo "Student ID: $studentID<br>\n";
echo "Is Enrolled: " . ($isEnrolled ? 'Yes' : 'No') . "<br>\n";
echo "Has Scholarship: " . ($hasScholarship ? 'Yes' : 'No') . "<br>\n";

// =============================================================================
// VARIABLE NAMING RULES
// =============================================================================

// Valid variable names
$name = "Valid";
$_age = 25;
$student1 = "Student One";
$COURSE_NAME = "PHP Programming";
$firstName = "John";
$last_name = "Doe";
$isActive = true;
$total2023 = 1000;


echo "INVALID Variable Names (Don't use these!):<br>";
echo "// These will cause errors:<br>\n";
echo "// \$2students = \"Error\";     // Starts with number<br>\n";
echo "// \$first-name = \"Error\";   // Contains hyphen<br>\n";
echo "// \$student name = \"Error\"; // Contains space<br>\n";
echo "// \$first@name = \"Error\";   // Contains @ symbol<br>\n";
echo "// \$class-2023 = \"Error\";   // Contains hyphen<br>\n";

// Case Sensitivity 
$student = "John";
$Student = "Jane";
$STUDENT = "Bob";

echo "\$student = \"$student\"<br>\n";
echo "\$Student = \"$Student\"<br>\n";
echo "\$STUDENT = \"$STUDENT\"<br>\n";
echo "These are three different variables!\n";
