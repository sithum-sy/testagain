<?php

// OOP Classes - Defining and Using Classes in PHP
// A class is a blueprint for creating objects. It encapsulates data and behavior.
class Car
{
    // Properties
    public $make;
    public $model;
    public $year;

    // Constructor
    public function __construct($make, $model, $year)
    {
        // Initializing properties
        $this->make = $make;
        $this->model = $model;
        $this->year = $year;
        // $this refers to the current object instance
    }

    // Method to display car details
    public function displayInfo()
    {
        return "Car: " . $this->year . " " . $this->make . " " . $this->model;
    }
}

// Creating an object of the Car class
$myCar = new Car("Toyota", "Corolla", 2020);

// Displaying car details
echo $myCar->displayInfo();

/*Note: Classes help in organizing code, promoting reusability, and implementing 
OOP principles like encapsulation and inheritance.
You can create multiple objects from the same class, each with its own properties 
and behaviors.*/

// Example of creating another object
$anotherCar = new Car("Honda", "Civic", 2019);
echo "\n" . $anotherCar->displayInfo();
// This demonstrates how to define a class, create objects, and use methods in PHP.

// Setting properties directly
$anotherCar->year = 2021;
echo "\nUpdated Year: " . $anotherCar->year;
// This shows how to modify object properties after creation.

/* Note: In a real-world application, consider using access modifiers 
 (public, private, protected) to control property and method visibility.*/

// Setters and Getters can also be implemented for better encapsulation.
// Example of a setter method
class Person
{
    private $name;

    // Setter method
    public function setName($name)
    {
        $this->name = $name;
    }

    // Getter method
    public function getName()
    {
        return $this->name;
    }
}

$person = new Person();
$person->setName("Alice");
echo "\nPerson's Name: " . $person->getName();
// This demonstrates encapsulation by using private properties and public methods.


// Access modifiers - Public, Private, Protected
// Public: Accessible from anywhere
// Private: Accessible only within the class
// Protected: Accessible within the class and its subclasses

// Example of access modifiers
class BankAccount
{
    private $accountNumber;
    private $balance;

    public function __construct($accountNumber, $initialBalance)
    {
        $this->accountNumber = $accountNumber;
        $this->balance = $initialBalance;
    }

    public function deposit($amount)
    {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function getAccountNumber()
    {
        return $this->accountNumber;
    }

    public function getBalance()
    {
        return $this->balance;
    }
}
$account = new BankAccount(123456, 1000);
$account->deposit(500);
echo "\nAccount Number: " . $account->getAccountNumber();
echo "\nAccount Balance: " . $account->getBalance();

// This example shows how private properties can be manipulated through public methods.

// Constructors and Destructors
// Constructors are special methods called when an object is created.
// Destructors are called when an object is destroyed or goes out of scope.
class Fruit
{
    public $name;

    // Constructor
    public function __construct($name)
    {
        $this->name = $name;
        echo "\nFruit " . $this->name . " created.";
    }

    // Destructor
    public function __destruct()
    {
        echo "\nFruit " . $this->name . " destroyed.";
    }
}
$apple = new Fruit("Apple");
unset($apple); // Explicitly destroying the object
// This demonstrates the use of constructors and destructors in PHP classes.
