<?php

$globalVar = "I am a global variable";

function testGlobalScope()
{
    global $globalVar; // Must use 'global' keyword
    echo "Inside function with global keyword: $globalVar<br>\n";
}

function testWithoutGlobal()
{
    // This won't work - $globalVar is not accessible
    // echo $globalVar;
    echo "Inside function without global keyword: Variable not accessible<br>\n";
}

echo "Outside function: $globalVar<br>\n";
testGlobalScope();
testWithoutGlobal();
