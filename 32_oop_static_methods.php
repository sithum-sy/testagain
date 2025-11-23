<?php

// OOP Static Methods - Defining and Using Static Methods in PHP
// Static methods belong to the class rather than any object instance.
class MathUtils
{
    // Static method to add two numbers
    public static function add($a, $b)
    {
        return $a + $b;
    }

    // Static method to subtract two numbers
    public static function subtract($a, $b)
    {
        return $a - $b;
    }
}

// Calling static methods without creating an instance
echo "Addition: " . MathUtils::add(5, 10);
echo "\nSubtraction: " . MathUtils::subtract(10, 5);

// Note: Static methods can only access static properties and methods.
// They cannot access instance properties or methods.

// Example of static property
class Counter
{
    // Static property to keep track of count
    public static $count = 0;

    // Static method to increment count
    public static function increment()
    {
        // Accessing static property using self::
        // self refers to the current class
        self::$count++;
    }

    // Static method to get current count
    public static function getCount()
    {
        return self::$count;
    }
}
// Incrementing the counter
Counter::increment();
Counter::increment();
echo "\nCurrent Count: " . Counter::getCount();
