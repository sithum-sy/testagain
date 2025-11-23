<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "webAppSem03";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  // fail fast for API; avoid printing credentials or HTML
  http_response_code(500);
  die(json_encode(['error' => 'Database connection failed']));
}

// ensure proper charset
$conn->set_charset('utf8mb4');
echo "Connected"; 
?>