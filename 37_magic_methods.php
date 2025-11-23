<?php

// Magic Methods - Understanding and Using Magic Methods in PHP
class Person
{
    private $name;
    private $age;

    public function __construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    // Magic method __get to access private properties
    public function __get($property)
    {
        if (property_exists($this, $property)) {
            return $this->$property;
        }
    }

    // Magic method __set to set private properties
    public function __set($property, $value)
    {
        if (property_exists($this, $property)) {
            $this->$property = $value;
        }
    }

    // Magic method __toString to define string representation of the object
    public function __toString()
    {
        return "Name: " . $this->name . ", Age: " . $this->age;
    }

    // Magic method __call to handle calls to undefined methods
    public function __call($method, $arguments)
    {
        return "Method '$method' does not exist.";
    }
}

$person = new Person("John", 30);

// Using __get magic method
echo "Name: " . $person->name;
echo "\nAge: " . $person->age;

// Using __set magic method
$person->age = 31;
echo "\nUpdated Age: " . $person->age;

// Using __toString magic method
echo "\n" . $person;

// Using __call magic method
echo "\n" . $person->undefinedMethod();
// Note: Magic methods in PHP are special methods that start with double underscores (__).
// They are automatically called in certain situations, such as when accessing properties or methods that do not exist.
// Common magic methods include __construct, __destruct, __get, __set, __toString, and __call.
// Magic methods help in implementing dynamic behavior and enhancing the functionality of classes.
