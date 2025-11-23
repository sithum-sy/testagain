<?php
// OOP Interfaces - Defining and Implementing Interfaces in PHP
interface Logger
{
    public function log($message);
}

class FileLogger implements Logger
{
    private $filePath;

    public function __construct($filePath)
    {
        $this->filePath = $filePath;
    }

    public function log($message)
    {
        file_put_contents($this->filePath, $message . PHP_EOL, FILE_APPEND);
    }
}

class DatabaseLogger implements Logger
{
    public function log($message)
    {
        // Simulating database logging
        echo "Logging to database: " . $message . "\n";
    }
}

// Using the FileLogger
$fileLogger = new FileLogger("app.log");
$fileLogger->log("This is a log message to the file.");

// Using the DatabaseLogger
$dbLogger = new DatabaseLogger();
$dbLogger->log("This is a log message to the database.");
// Note: Interfaces define a contract that implementing classes must follow.
// They declare methods that must be implemented in the classes that use the interface.
// This promotes consistency and allows for polymorphism in OOP design.
// Example of using interfaces for type hinting
function logMessage(Logger $logger, $message)
{
    $logger->log($message);
}
logMessage($fileLogger, "Logging via type-hinted function to file.");
logMessage($dbLogger, "Logging via type-hinted function to database.");
// This demonstrates how to define and use interfaces in PHP OOP.

// Abstract Classes Vs Interfaces
// Abstract classes can have both abstract methods (without implementation) and concrete methods (with implementation).
// Interfaces can only have method declarations without any implementation.
// A class can implement multiple interfaces but can only extend one abstract class.
// Example of attempting to implement multiple interfaces
interface Notifier
{
    public function notify($message);
}
class AdvancedLogger implements Logger, Notifier
{
    public function log($message)
    {
        echo "Logging: " . $message . "\n";
    }

    public function notify($message)
    {
        echo "Notifying: " . $message . "\n";
    }
}
$advancedLogger = new AdvancedLogger();
$advancedLogger->log("Advanced log message.");
$advancedLogger->notify("Advanced notification message.");
// This shows how a class can implement multiple interfaces to provide different functionalities.
// Note: Interfaces are a powerful tool in OOP for defining roles and capabilities that classes can adopt,
// promoting a flexible and modular code structure.
