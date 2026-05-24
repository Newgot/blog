<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use app\Controllers\CategoryController;
use app\Controllers\HomeController;
use app\Controllers\PostController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';

if ($uri === '/') {
    (new HomeController())->index();
    exit;
}

$segments = explode('/', trim($uri, '/'));
$segments = array_map('urldecode', $segments);

if ($segments[0] === 'category' && !empty($segments[1])) {
    (new CategoryController())->show($segments[1]);
    exit;
}

if ($segments[0] === 'post' && !empty($segments[1])) {
    (new PostController())->show($segments[1]);
    exit;
}

http_response_code(404);
echo "404 Not Found";
