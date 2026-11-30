<?php
// forms/schedule_tour.php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

require_once __DIR__ . '/_sanitize.php';

$name    = sfCleanText($_POST['name'] ?? '', 120);
$email   = sfCleanEmail($_POST['email'] ?? '');
$phone   = sfCleanPhone($_POST['phone'] ?? '');
$date    = sfCleanText($_POST['date'] ?? '', 40);
$time    = sfCleanText($_POST['time'] ?? '', 40);
$message = sfCleanText($_POST['message'] ?? '', 2000, true);

if (!sfIsValidName($name)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name should only contain letters (no numbers).']);
    exit;
}

if ($email === '' || !sfIsValidPhone($phone) || $date === '' || $time === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required tour booking fields with a valid email and phone number.']);
    exit;
}

$dataDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

$file = $dataDir . DIRECTORY_SEPARATOR . 'tours.json';
$tours = [];
if (file_exists($file)) {
    $decoded = json_decode((string) file_get_contents($file), true);
    if (is_array($decoded)) {
        $tours = $decoded;
    }
}

$tours[] = [
    'id'         => uniqid('tour_', true),
    'name'       => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
    'email'      => $email,
    'phone'      => htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'),
    'date'       => htmlspecialchars($date, ENT_QUOTES, 'UTF-8'),
    'time'       => htmlspecialchars($time, ENT_QUOTES, 'UTF-8'),
    'message'    => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
    'status'     => 'Pending',
    'created_at' => date('c'),
];

if (file_put_contents($file, json_encode($tours, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
    http_response_code(503);
    echo json_encode(['success' => false, 'message' => 'Unable to save the request. Please call the school.']);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Your campus tour has been scheduled! Our admissions office will contact you to confirm.'
]);

