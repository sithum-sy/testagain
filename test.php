<?php
$house_rent = 500;
function expenses($other)
{
    $house_rent = 600 + $other;
    echo $house_rent;
    return $house_rent;
}
expenses(150);
echo " " . $house_rent;

#this is a comment
#this is also comment