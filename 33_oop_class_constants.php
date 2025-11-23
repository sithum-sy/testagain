<?php

// OOP Class Constants - Defining and Using Class Constants in PHP
class MathConstants
{
    // Defining class constants
    const PI = 3.14159;
    const E = 2.71828;

    // Method to get the value of PI
    public static function getPi()
    {
        return self::PI;
    }

    // Method to get the value of E
    public static function getE()
    {
        return self::E;
    }
}

// Accessing class constants
echo "Value of PI: " . MathConstants::getPi();
echo "\nValue of E: " . MathConstants::getE();

// Note: Class constants are defined using the const keyword and are accessed using the scope resolution operator (::).
// They are useful for defining values that should not change and are shared across all instances of the class.
// Class constants are case-sensitive by default. You can also define them in uppercase by convention.

// Example of accessing constants directly
echo "\nValue of PI: " . MathConstants::PI;
echo "\nValue of E: " . MathConstants::E;
