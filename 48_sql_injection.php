<?php
// SQL injection is an attack where untrusted input is inserted into SQL queries,
// allowing attackers to read/modify/delete data or execute arbitrary SQL.

// Preventive steps (high level):
// - Use parameterized queries / prepared statements (PDO or mysqli).
// - Validate and sanitize inputs (whitelisting when possible).
// - Principle of least privilege: DB user with only needed rights.
// - Turn off verbose DB errors in production; log server-side.
// - Disable emulated prepares in PDO and use native prepares when available.
// - Avoid concatenating user input into SQL (including identifiers); escape identifiers safely.

// Example: insert with bound parameters
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if ($name && $email) {
    $stmt = $pdo->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');
    $stmt->execute([':name' => $name, ':email' => $email]);
}

// Example: safe handling of IN (...) lists
$ids = [1, 2, 3]; // ideally derived and validated from server-side logic
if (!empty($ids)) {
    // build placeholders for each id, then bind values
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id IN ($placeholders)");
    $stmt->execute($ids); // values bound positionally
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Example: mysqli prepared statement
$mysqli = new mysqli('localhost', 'dbuser', 'dbpass', 'testdb');
if ($mysqli->connect_error) {
    error_log($mysqli->connect_error);
} else {
    $username = $_POST['username'] ?? '';
    // basic validation
    if (preg_match('/^[a-z0-9_]{3,20}$/i', $username)) {
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($uid);
        $stmt->fetch();
        $stmt->close();
    }
    $mysqli->close();
}

// Other practical tips:
// - Use HTTPS to protect data in transit.
// - Use stored procedures carefully (still use parameters).
// - Remove dangerous database privileges from the app user (DROP, ALTER, etc. if not needed).
// - Keep database and drivers updated.
// - Use an ORM or query builder that uses parameterization by default.
// - Log suspicious activity and rate-limit sensitive endpoints.