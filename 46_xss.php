<?php
// Very concise XSS summary and PHP prevention tips 

// What is XSS? (Cross-Site Scripting)
// - An attacker injects malicious script into pages viewed by other users.
// - Types: Reflected (in request/URL), Stored (saved on server, e.g., comments), DOM-based 
// (client-side JS).

// Core prevention principles (in order):
// 1) Escape on output (context-aware). For HTML text use htmlspecialchars():
//    echo htmlspecialchars($userInput, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
// 2) Validate and sanitize input (but do not rely on this alone for preventing XSS).
// 3) Use Content Security Policy (CSP) headers to limit allowed script sources:
//    header("Content-Security-Policy: default-src 'self'; script-src 'self';");
// 4) Use HttpOnly and Secure flags on cookies to reduce token theft.
// 5) Prefer templating engines that auto-escape (Twig, Blade) for views.

// Very short examples:
// Safe echo:
//$name = $_GET['name'] ?? '';
//echo htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// CSP header (send before any output):
// header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-...';");

// Input retrieval (basic validation):
// $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

// Notes for students:
// - Never insert raw user data into HTML, JS, CSS, or attributes without proper encoding for that context.
// - Escaping functions depend on context: HTML, attribute, JS string, URL.
// - Stored XSS is the most dangerous: always escape when rendering stored data.

return true;

