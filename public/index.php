<?php
// Load .env (simple loader)
if (!file_exists(__DIR__ . '/../.env')) {
    die('Tạo file .env với config DB!');
}
$lines = file(__DIR__ . '/../.env');
foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || strpos($line, '#') === 0) continue;
    if (strpos($line, '=') !== false) {
        putenv($line);
        // also populate superglobals so both getenv() and $_ENV/$_SERVER work
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        $_ENV[$k] = $v;
        $_SERVER[$k] = $v;
    }
}

// Autoload OOP
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    // Project folder uses `App` (capital A)
    $base_dir = __DIR__ . '/../App/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) require $file;
});

// Parse URL
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$url = trim(parse_url($requestUri, PHP_URL_PATH), '/');
$parts = explode('/', $url);

$controllerName = ucfirst($parts[0] ?? 'Home') . 'Controller';
$method = $parts[1] ?? 'index';
$id = $parts[2] ?? null;

$controllerClass = "App\\Controllers\\$controllerName";
if (class_exists($controllerClass)) {
    $controller = new $controllerClass();
    if (method_exists($controller, $method)) {
        if ($id) {
            $controller->$method($id);
        } else {
            $controller->$method();
        }
    } else {
        echo 'Method không tồn tại!';
    }
} else {
    echo 'Controller không tồn tại! Thử /home/index';
}
?>