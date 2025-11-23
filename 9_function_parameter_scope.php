<?php

$originalValue = 10;

function testParameterScope($param)
{
    $param = 999; // This only changes the local copy
    echo "Inside function: param = $param<br>\n";
}

function testReferenceParameter(&$param)
{
    $param = 777; // This changes the original variable
    echo "Inside reference function: param = $param<br>\n";
}

echo "Original value: $originalValue<br>\n";
testParameterScope($originalValue);
echo "After normal function: $originalValue<br>\n";
testReferenceParameter($originalValue);
echo "After reference function: $originalValue<br>\n";
