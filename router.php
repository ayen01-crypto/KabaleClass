<?php
// Router for PHP built-in server in Replit
// This handles routing for the application

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = __DIR__ . $uri;

// Serve static files directly
if ($uri !== '/' && file_exists($path) && !is_dir($path)) {
    // Let PHP's built-in server handle static files
    return false;
}

// Route to index.php for directory requests
if (is_dir($path) && file_exists($path . '/index.php')) {
    require $path . '/index.php';
    return true;
}

// For root or when file doesn't exist, route to index.php
if ($uri === '/' || !file_exists($path)) {
    require __DIR__ . '/index.php';
    return true;
}

return false;
