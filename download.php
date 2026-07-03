<?php
$file = $_GET['file'] ?? '';

if (!file_exists($file)) {
    http_response_code(404);
    exit("File not found");
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($file));
header('Cache-Control: no-cache');

readfile($file);
exit;
?>