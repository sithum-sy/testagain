<?php
// Purpose: demonstrate how to open a browser, visit a page and check the title.
// Requirements:
//   composer require --dev php-webdriver/webdriver
//   Download chromedriver.exe and run: .\chromedriver.exe --port=9515
//   Or run Selenium via Docker: docker run -d -p 4444:4444 selenium/standalone-chrome
// Run (PowerShell): php 45_selenium.php

require __DIR__ . '/vendor/autoload.php'; // adjust if composer autoload is elsewhere

use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Chrome\ChromeOptions;

// 1) Connect to the browser driver (Chromedriver on 9515 or Selenium at /wd/hub)
$serverUrl = 'http://localhost:9515'; // or 'http://localhost:4444/wd/hub' for Selenium server

// 2) Configure headless Chrome options (headless is convenient for CI)
$options = new ChromeOptions();
$options->addArguments(['--headless=new', '--disable-gpu', '--window-size=1200,800']);

$capabilities = DesiredCapabilities::chrome();
$capabilities->setCapability(ChromeOptions::CAPABILITY, $options);

// 3) Create the RemoteWebDriver instance (throws on connection error)
try {
	$driver = RemoteWebDriver::create($serverUrl, $capabilities, 5000, 120000);
} catch (Exception $e) {
	echo "Could not connect to WebDriver at {$serverUrl}: " . $e->getMessage() . PHP_EOL;
	exit(2);
}

// 4) Visit the app's URL (adjust to your local app URL)
$appUrl = 'http://localhost/Practicals-Sem03/';
$driver->get($appUrl);
echo "Visited: " . $driver->getCurrentUrl() . PHP_EOL;

// 5) Inspect the page title and verify
$title = $driver->getTitle();
echo "Page title: '{$title}'" . PHP_EOL;

$expectedTitle = 'Practicals-Sem03'; // adjust as needed
if ($title === $expectedTitle) {
	echo "PASS: title matches expected ('{$expectedTitle}')" . PHP_EOL;
	$driver->quit();
	exit(0);
}

echo "FAIL: expected '{$expectedTitle}' but found '{$title}'" . PHP_EOL;
$driver->quit();
exit(1);

