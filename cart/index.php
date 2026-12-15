<?php
session_start();

$routes = [
    'product' => 'ProductController',
    'cart'    => 'CartController',
    'order'   => 'OrderController',
];

$c = $_GET['c'] ?? 'product';
$a = $_GET['a'] ?? 'index';

if (!isset($routes[$c])) {
    http_response_code(404);
    exit('Không tìm thấy trang.');
}

$class = $routes[$c];
require_once __DIR__ . "/controllers/$class.php";

$controller = new $class();
if (!method_exists($controller, $a)) {
    http_response_code(404);
    exit('Không tìm thấy hành động.');
}

$controller->$a();
