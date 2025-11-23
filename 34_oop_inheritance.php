<?php

// OOP Inheritance - Understanding Inheritance in PHP
class Animal
{
    protected $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function speak()
    {
        return "Animal makes a sound.";
    }
}

class Dog extends Animal
{
    public function speak()
    {
        return "Bark! My name is " . $this->name;
    }
}

class Cat extends Animal
{
    public function speak()
    {
        return "Meow! My name is " . $this->name;
    }
}

// Creating objects of derived classes
$dog = new Dog("Buddy");
$cat = new Cat("Whiskers");

echo $dog->speak();
echo "\n";
echo $cat->speak();
// Note: Inheritance allows a class (child class) to inherit properties and methods from another class (parent class).
// This promotes code reusability and establishes a hierarchical relationship between classes.

// The 'extends' keyword is used to create a child class that inherits from a parent class.
// Child classes can override parent class methods to provide specific implementations.

// Example of using parent class method
class Bird extends Animal
{
    public function speak()
    {
        return parent::speak() . " Chirp! My name is " . $this->name;
    }
}
$bird = new Bird("Tweety");
echo "\n" . $bird->speak();
// This demonstrates how to call the parent class method using 'parent::' keyword.
// Note: Access modifiers (public, protected, private) control the visibility of properties and methods in inheritance.
// 'protected' properties and methods can be accessed within the class and by derived classes.
// 'private' properties and methods are accessible only within the class they are defined in.

// Example of multi-level inheritance
class Puppy extends Dog
{
    public function speak()
    {
        return "Yip! I'm a puppy named " . $this->name;
    }
}
$puppy = new Puppy("Max");
echo "\n" . $puppy->speak();
// This shows multi-level inheritance where Puppy inherits from Dog, which in turn inherits from Animal.
// Note: PHP does not support multiple inheritance (a class cannot inherit from more than one class).
// However, you can achieve similar functionality using interfaces and traits.

// final keyword to prevent inheritance
final class Fish extends Animal
{
    public function speak()
    {
        return "Blub! My name is " . $this->name;
    }
}
// The Fish class cannot be extended further due to the 'final' keyword.    
$fish = new Fish("Nemo");
echo "\n" . $fish->speak();
// This demonstrates the use of the 'final' keyword to prevent further inheritance.

// Note: Inheritance is a fundamental concept in OOP that helps in creating a structured and maintainable codebase.
class BankAccount
{
    protected $accountNumber;
    protected $balance;

    public function __construct($accountNumber, $balance)
    {
        $this->accountNumber = $accountNumber;
        $this->balance = $balance;
    }

    public function deposit($amount)
    {
        $this->balance += $amount;
    }

    public function withdraw($amount)
    {
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "Insufficient funds.";
        }
    }
}

class SavingsAccount extends BankAccount
{
    private $interestRate;

    public function __construct($accountNumber, $balance, $interestRate)
    {
        parent::__construct($accountNumber, $balance);
        $this->interestRate = $interestRate;
    }

    public function applyInterest()
    {
        $this->balance += $this->balance * $this->interestRate / 100;
    }

    public function getAccountInfo()
    {
        return "Account Number: " . $this->accountNumber . ", Balance: " . $this->balance . ", Interest Rate: " . $this->interestRate . "%";
    }
}
