<?php

declare(strict_types=1);

// The PHP development server serves normal files and routes itself. Chromium
// also needs byte ranges for seeking the films as the visitor scrolls.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if ($path === '/api/capture') {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    require __DIR__ . '/app/api/capture.php';
    return true;
}
if (!is_string($path) || !preg_match('~^/assets/media/([A-Za-z0-9_-][A-Za-z0-9_.-]*\.mp4)$~D', $path, $matches)) {
    return false;
}

$directory = __DIR__ . '/public/assets/media';
$file = realpath($directory . '/' . $matches[1]);
if ($file === false || dirname($file) !== realpath($directory) || !is_file($file)) {
    http_response_code(404);
    return true;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'GET' && $method !== 'HEAD') {
    http_response_code(405);
    header('Allow: GET, HEAD');
    return true;
}

$stream = fopen($file, 'rb');
if ($stream === false) {
    http_response_code(500);
    return true;
}
$stat = fstat($stream);
$size = $stat['size'];
$modified = gmdate('D, d M Y H:i:s', $stat['mtime']) . ' GMT';
header('Content-Type: video/mp4');
header('Accept-Ranges: bytes');
header('Last-Modified: ' . $modified);
header('X-Content-Type-Options: nosniff');

$start = 0;
$length = $size;
$range = $_SERVER['HTTP_RANGE'] ?? null;
$validator = $_SERVER['HTTP_IF_RANGE'] ?? $modified;
if ($range !== null && $validator === $modified) {
    $valid = preg_match('/^bytes=(\d*)-(\d*)$/iD', trim($range), $parts)
        && ($parts[1] !== '' || $parts[2] !== '')
        && $size > 0;

    if ($valid) {
        if ($parts[1] === '') {
            $start = max(0, $size - (int) $parts[2]);
            $end = $size - 1;
        } else {
            $start = (int) $parts[1];
            $end = $parts[2] === '' ? $size - 1 : min((int) $parts[2], $size - 1);
        }
        $valid = $start <= $end;
    }

    if (!$valid) {
        http_response_code(416);
        header('Content-Range: bytes */' . $size);
        header('Content-Length: 0');
        fclose($stream);
        return true;
    }

    http_response_code(206);
    header("Content-Range: bytes $start-$end/$size");
    $length = $end - $start + 1;
}

header('Content-Length: ' . $length);
if ($method === 'GET' && $length > 0) {
    $output = fopen('php://output', 'wb');
    stream_copy_to_stream($stream, $output, $length, $start);
    fclose($output);
}
fclose($stream);
return true;
