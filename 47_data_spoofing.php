<?php
// Data spoofing is when an attacker forges or manipulates client-supplied data 
// (forms, headers, cookies, hidden fields, uploads)
// to impersonate another user or to alter application behavior.

// Preventive actions in PHP (concise examples):

// 1) Never trust client input — validate and sanitize server-side:
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
// ...check results...
if ($id === false || !$name) {
    // invalid input
    // ...handle error...
}

// 2) Use prepared statements to avoid tampering affecting queries:
try {
    // ...existing code...
    $pdo = new PDO('mysql:host=localhost;dbname=test', 'user', 'pass', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $user = $stmt->fetch();
    // ...existing code...
} catch (PDOException $e) {
    // ...existing code...
}

// 3) Protect against CSRF — use tokens:
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['csrf_token'];
// When processing POST:
$submitted = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'], $submitted)) {
    // invalid request
    // ...handle error...
}

// 4) Secure file uploads — validate MIME type and use a safe filename:
if (!empty($_FILES['file']['tmp_name'])) {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['file']['tmp_name']);
    $allowed = ['image/png'=>'png', 'image/jpeg'=>'jpg'];
    if (!isset($allowed[$mime])) {
        // invalid file type
        // ...handle error...
    } else {
        $safeName = bin2hex(random_bytes(8)).'.'.$allowed[$mime];
        move_uploaded_file($_FILES['file']['tmp_name'], __DIR__.'/uploads/'.$safeName);
    }
}

// 5) Session hardening — regenerate id and set secure cookie flags:
session_regenerate_id(true);
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'] ?? '',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax'
]);

// 6) Server-side authorization — never rely on client role fields:
$roleFromClient = $_POST['role'] ?? null;
// Instead, fetch user role from server/session
$role = $_SESSION['user_role'] ?? 'guest';
// enforce permission checks based on $role

// 7) Additional best practices (short):
// - Use HTTPS; validate lengths and ranges; log suspicious requests; rate-limit sensitive endpoints.
// - Mask or sign critical client-supplied values (HMAC) if you must store them client-side.
// - Keep dependencies up to date and review upload directories for execution permissions.
