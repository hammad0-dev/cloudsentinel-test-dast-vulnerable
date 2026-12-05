<?php
// Router for PHP's built-in server: answers /health, otherwise serves files.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/health') {
    header('Content-Type: application/json');
    echo '{"status":"ok"}';
    return true;
}
return false;
