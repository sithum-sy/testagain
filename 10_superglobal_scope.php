<?php

function testSuperglobals()
{
    // These work without 'global' keyword
    echo "Server info: " . $_SERVER['PHP_SELF'] . "<br>\n";
    echo "Current session ID: " . session_id() . "<br>\n";

    // Set a custom superglobal value
    $GLOBALS['custom'] = "This is accessible everywhere";
    $_SESSION['user'] = "student123";
}

session_start(); // Start session for demo
testSuperglobals();
echo "Outside function: " . $GLOBALS['custom'] . "<br>\n";
echo "Session user: " . $_SESSION['user'] . "<br>\n";
