<?php

function testLocalScope()
{
    $localVar = "I am a local variable";
    echo "Inside function: $localVar<br>\n";
}

testLocalScope();

// This will cause an error if uncommented:
// echo "Outside function: $localVar";
