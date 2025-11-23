<?php

function testStaticScope()
{
    static $staticCounter = 0; // Initialized only once
    $regularCounter = 0;       // Reset every time

    $staticCounter++;
    $regularCounter++;

    echo "Static counter: $staticCounter, Regular counter: $regularCounter<br>\n";
}

echo "Calling function multiple times:<br>\n";
testStaticScope(); // Static: 1, Regular: 1
testStaticScope(); // Static: 2, Regular: 1
testStaticScope(); // Static: 3, Regular: 1