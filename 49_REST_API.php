<?php
require 'db.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

// get id from PATH_INFO or query string
$id = null;
if (!empty($_SERVER['PATH_INFO'])) {
    $parts = explode('/', trim($_SERVER['PATH_INFO'], '/'));
    if (isset($parts[0]) && is_numeric($parts[0])) {
        $id = (int)$parts[0];
    }
}
if ($id === null && isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}

function send_json($payload, $code = 200) {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function get_json_body() {
    $body = file_get_contents('php://input');
    $data = json_decode($body, true);
    return is_array($data) ? $data : [];
}

// Basic validators
function valid_name($s) {
    return is_string($s) && strlen(trim($s)) > 0 && strlen($s) <= 30;
}
function valid_email($e) {
    return filter_var($e, FILTER_VALIDATE_EMAIL) !== false;
}

switch ($method) {
    case 'GET':
        if ($id !== null) {
            // fetch single
            $stmt = $conn->prepare('SELECT id, firstname, lastname, email, reg_date FROM MyGuests WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $stmt->close();
            if ($row) send_json($row, 200);
            send_json(['error' => 'Not found'], 404);
        } else {
            // list all
            $res = $conn->query('SELECT id, firstname, lastname, email, reg_date FROM MyGuests ORDER BY id ASC');
            $rows = [];
            while ($r = $res->fetch_assoc()) $rows[] = $r;
            send_json($rows, 200);
        }
        break;

    case 'POST':
        // create new
        $data = get_json_body();
        $firstname = $data['firstname'] ?? '';
        $lastname  = $data['lastname'] ?? '';
        $email     = $data['email'] ?? null;

        if (!valid_name($firstname) || !valid_name($lastname) || ($email !== null && !valid_email($email))) {
            send_json(['error' => 'Invalid input'], 400);
        }

        $stmt = $conn->prepare('INSERT INTO MyGuests (firstname, lastname, email) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $firstname, $lastname, $email);
        if ($stmt->execute()) {
            $newId = $stmt->insert_id;
            $stmt->close();
            send_json(['message' => 'Created', 'id' => $newId], 201);
        } else {
            $stmt->close();
            send_json(['error' => 'Insert failed'], 500);
        }
        break;

    case 'PUT':
        // replace entire resource; require id
        if ($id === null) send_json(['error' => 'Missing id'], 400);
        $data = get_json_body();
        $firstname = $data['firstname'] ?? null;
        $lastname  = $data['lastname'] ?? null;
        $email     = $data['email'] ?? null;

        if (!valid_name($firstname) || !valid_name($lastname) || ($email !== null && !valid_email($email))) {
            send_json(['error' => 'Invalid input'], 400);
        }

        $stmt = $conn->prepare('UPDATE MyGuests SET firstname = ?, lastname = ?, email = ? WHERE id = ?');
        $stmt->bind_param('sssi', $firstname, $lastname, $email, $id);
        $stmt->execute();
        if ($stmt->affected_rows >= 0) {
            $stmt->close();
            send_json(['message' => 'Updated'], 200);
        }
        $stmt->close();
        send_json(['error' => 'Update failed'], 500);
        break;

    case 'PATCH':
        // partial update
        if ($id === null) send_json(['error' => 'Missing id'], 400);
        $data = get_json_body();
        $fields = [];
        $types = '';
        $values = [];

        if (isset($data['firstname'])) {
            if (!valid_name($data['firstname'])) send_json(['error' => 'Invalid firstname'], 400);
            $fields[] = 'firstname = ?';
            $types .= 's';
            $values[] = $data['firstname'];
        }
        if (isset($data['lastname'])) {
            if (!valid_name($data['lastname'])) send_json(['error' => 'Invalid lastname'], 400);
            $fields[] = 'lastname = ?';
            $types .= 's';
            $values[] = $data['lastname'];
        }
        if (array_key_exists('email', $data)) { // allow null
            $emailVal = $data['email'];
            if ($emailVal !== null && !valid_email($emailVal)) send_json(['error' => 'Invalid email'], 400);
            $fields[] = 'email = ?';
            $types .= 's';
            $values[] = $emailVal;
        }

        if (empty($fields)) send_json(['error' => 'No updatable fields'], 400);

        $sql = 'UPDATE MyGuests SET ' . implode(', ', $fields) . ' WHERE id = ?';
        $types .= 'i';
        $values[] = $id;

        $stmt = $conn->prepare($sql);
        // bind params dynamically
        $bind_names[] = $types;
        for ($i = 0; $i < count($values); $i++) {
            $bind_name = 'bind' . $i;
            $$bind_name = $values[$i];
            $bind_names[] = &$$bind_name;
        }
        call_user_func_array([$stmt, 'bind_param'], $bind_names);
        $stmt->execute();
        if ($stmt->affected_rows >= 0) {
            $stmt->close();
            send_json(['message' => 'Patched'], 200);
        }
        $stmt->close();
        send_json(['error' => 'Patch failed'], 500);
        break;

    case 'DELETE':
        if ($id === null) send_json(['error' => 'Missing id'], 400);
        $stmt = $conn->prepare('DELETE FROM MyGuests WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            $stmt->close();
            send_json(['message' => 'Deleted'], 200);
        } else {
            $stmt->close();
            send_json(['error' => 'Not found'], 404);
        }
        break;

    default:
        header('Allow: GET, POST, PUT, PATCH, DELETE');
        send_json(['error' => 'Method not allowed'], 405);
}
?>