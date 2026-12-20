<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/site.php';
require dirname(__DIR__) . '/app/marketing.php';
$locales = require dirname(__DIR__) . '/app/locales.php';
$requestPath = rtrim(explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0], '/') ?: '/';
if ($requestPath === '/api/capture') {
    require dirname(__DIR__) . '/src/worker/api/capture.php';
    exit;
}
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}
$path = $requestPath;
[$first, $rest] = array_pad(explode('/', substr($path, 1), 2), 2, '');
$locale = isset($locales[$first]) ? $first : 'en';
$routes = require dirname(__DIR__) . '/app/routes.php';
if ($first === 'en') {
    $canonicalPath = '/' . $rest;
    if (isset($routes[$canonicalPath])) {
        $page = $routes[$canonicalPath];
        header('Location: ' . languageHref('en'), true, 308);
        exit;
    }
}
$page = $routes[$path] ?? null;
if ($page === null) {
    http_response_code(404);
}
header('Content-Type: text/html; charset=utf-8');
header('Content-Language: ' . $locales[$locale]['lang']);
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; font-src 'self'; img-src 'self' data: https://ledger.io https://imagedelivery.net; media-src 'self' https://*.cloudflarestream.com https://videodelivery.net; connect-src 'self'; frame-src 'none'; object-src 'none'; form-action 'self'; base-uri 'none'");
if ($method !== 'HEAD') {
    require dirname(__DIR__) . '/views/layout.php';
}
