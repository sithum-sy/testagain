<?php

// OOP Abstract Classes - Understanding Abstract Classes in PHP
abstract class Shape
{
    protected $color;

    public function __construct($color)
    {
        $this->color = $color;
    }

    abstract public function getArea();

    public function getColor()
    {
        return $this->color;
    }
}

class Rectangle extends Shape
{
    private $width;
    private $height;

    public function __construct($color, $width, $height)
    {
        parent::__construct($color);
        $this->width = $width;
        $this->height = $height;
    }

    public function getArea()
    {
        return $this->width * $this->height;
    }
}

class Circle extends Shape
{
    private $radius;

    public function __construct($color, $radius)
    {
        parent::__construct($color);
        $this->radius = $radius;
    }

    public function getArea()
    {
        return pi() * $this->radius * $this->radius;
    }
}

// Creating objects of derived classes
$rectangle = new Rectangle("Red", 5, 10);
$circle = new Circle("Blue", 7);

echo "Rectangle Area: " . $rectangle->getArea();
echo "\n";
echo "Circle Area: " . $circle->getArea();
echo "\n";
echo "Rectangle Color: " . $rectangle->getColor();
echo "\n";
echo "Circle Color: " . $circle->getColor();
// Note: Abstract classes cannot be instantiated directly. They are meant to be extended by other classes.
// Abstract methods defined in an abstract class must be implemented by the derived classes.
// This promotes a common interface for all subclasses while allowing them to provide specific implementations.
// Abstract classes can also have concrete methods (like getColor()) that can be used by derived
// classes without the need for redefinition.
// Example of attempting to instantiate an abstract class (will cause an error)
$shape = new Shape("Green"); // Error: Cannot instantiate abstract class


// This demonstrates the concept of abstract classes and methods in PHP OOP.
