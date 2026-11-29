<?php
/** Authorised document download only; attachments are not public URLs. */
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
sfAdminSession(); sfAdminRequire();
$file = (string) ($_GET['file'] ?? '');
if ($file === '' || basename($file) !== $file || !preg_match('/^[A-Za-z0-9_-]+\.(?:pdf|jpg|jpeg|png)$/i', $file)) {
    http_response_code(400); exit('Invalid file.');
}
$base = realpath(dirname(__DIR__) . '/uploads/docs');
$target = $base ? realpath($base . DIRECTORY_SEPARATOR . $file) : false;
if (!$target || !$base || !str_starts_with($target, $base . DIRECTORY_SEPARATOR) || !is_file($target)) {
    http_response_code(404); exit('File not found.');
}
$mime = mime_content_type($target) ?: 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $file . '"');
header('Content-Length: ' . filesize($target));
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
readfile($target);
