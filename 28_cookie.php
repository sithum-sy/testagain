<?php
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     // Set a cookie
//     setcookie("user", $_POST["name"], time() + 3600); // 1 hour expiration
//     echo "Cookie set for user: " . $_POST["name"];
// }

// Setting a cookie
$cookie_name = "user";
$cookie_value = "John Doe";
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/"); // 86400 = 1 day

// Modify a cookie
// setcookie($cookie_name, "Jane Doe", time() + (86400 * 30), "/"); // Change value

// Delete a cookie
// setcookie($cookie_name, "", time() - 3600, "/"); // Expire the cookie
// Note: Cookies must be set before any HTML output

// Check if the cookie is enabled
if (count($_COOKIE) > 0) {
    echo "Cookies are enabled.<br>";
} else {
    echo "Cookies are disabled.<br>";
}
?>
<html>

<body>

    <?php
    if (!isset($_COOKIE[$cookie_name])) {
        echo "Cookie named '" . $cookie_name . "' is not set!";
    } else {
        echo "Cookie '" . $cookie_name . "' is set!<br>";
        echo "Value is: " . $_COOKIE[$cookie_name];
    }
    ?>

</body>

</html>

<!-- What Are Cookies in PHP?

Cookies are small pieces of data stored on the client’s computer (browser) by the web server.
They help a website remember information about a user between page visits or even after the browser is closed.

When a user visits a website:

The server sends a cookie to the browser using the setcookie() function.

The browser stores that cookie locally.

On every future visit to the same site, the browser automatically sends the cookie back to the server.

The server can then read it using the $_COOKIE superglobal array.


Why Cookies Are Used

Cookies are used to store:

User preferences (e.g., language = "English")

Login details (non-sensitive info like username)

Theme settings (e.g., dark/light mode)

Shopping cart items

“Remember me” features

Basically, cookies give websites memory. -->


<!-- Cookies vs Sessions in PHP -->
<!-- Cookies are stored on the client-side (browser) and can be accessed by both the client and server. They have size limitations (usually around 4KB) and can persist for a specified duration.
Sessions, on the other hand, are stored on the server-side and are used to maintain state across multiple pages. They can store larger amounts of data and are typically used for sensitive information (e.g., user authentication).
Use cookies for non-sensitive data that needs to persist across sessions. Use sessions for sensitive data and when you need to store larger amounts of information. -->