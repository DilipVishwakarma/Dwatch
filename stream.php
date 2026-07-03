<?php
$file = $_GET['file'] ?? '';

if (!file_exists($file)) {
    http_response_code(404);
    exit;
}

$size = filesize($file);
$start = 0;
$end = $size - 1;

header("Content-Type: video/mp4");
header("Accept-Ranges: bytes");

if (isset($_SERVER['HTTP_RANGE'])) {
    preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches);
    $start = intval($matches[1]);
    if (!empty($matches[2])) $end = intval($matches[2]);
    header("HTTP/1.1 206 Partial Content");
}

$length = $end - $start + 1;

header("Content-Length: $length");
header("Content-Range: bytes $start-$end/$size");

$fp = fopen($file, 'rb');
fseek($fp, $start);

$buffer = 1024 * 8;

while (!feof($fp) && ftell($fp) <= $end) {
    echo fread($fp, $buffer);
    flush();
}

fclose($fp);
exit;
?>