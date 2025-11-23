<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $civilStatus = htmlspecialchars(trim($_POST["civilStatus"]));
    $employmentStatus = htmlspecialchars(trim($_POST["employmentStatus"]));
    $languages = isset($_POST["languages"]) ? $_POST["languages"] : [];
    $comments = htmlspecialchars(trim($_POST["comments"]));

    // Trim is used to remove any extra spaces
    // htmlspecialchars is used to prevent XSS attacks

    // Display the submitted data
    echo "<h1>Submitted User Information</h1>";
    echo "<p>Name: $name</p>";
    echo "<p>Email: $email</p>";
    echo "<p>Civil Status: $civilStatus</p>";
    echo "<p>Employment Status: $employmentStatus</p>";
    echo "<p>Languages: " . implode(", ", $languages) . "</p>";
    echo "<p>Comments: $comments</p>";
}
