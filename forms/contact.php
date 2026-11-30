<?php
// forms/contact.php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

require_once __DIR__ . '/_sanitize.php';

$name    = sfCleanText($_POST['name'] ?? '', 120);
$email   = sfCleanEmail($_POST['email'] ?? '');
$subject = sfCleanText($_POST['subject'] ?? '', 200);
$message = sfCleanText($_POST['message'] ?? '', 4000, true);

if (!sfIsValidName($name)) {
    http_response_code(400);
    echo 'Name should only contain letters (no numbers).';
    exit;
}

if ($email === '' || strlen($subject) < 3 || strlen($message) < 10) {
    http_response_code(400);
    echo 'Please complete all required fields with a valid email address.';
    exit;
}

$dataDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

$file = $dataDir . DIRECTORY_SEPARATOR . 'messages.json';
$messages = [];
if (file_exists($file)) {
    $decoded = json_decode((string) file_get_contents($file), true);
    if (is_array($decoded)) {
        $messages = $decoded;
    }
}

$messages[] = [
    'id'         => uniqid('msg_', true),
    'name'       => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
    'email'      => $email,
    'subject'    => htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'),
    'message'    => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
    'status'     => 'Unread',
    'created_at' => date('c'),
];

if (file_put_contents($file, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
    http_response_code(503);
    echo 'Unable to save your request. Please call the school.';
    exit;
}

echo 'OK';

