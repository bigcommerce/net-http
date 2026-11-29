<?php
/**
 * Router script for PHP's built-in web server (see TestServer), providing the
 * endpoints the HTTP client tests exercise.
 */

$routes = [
	'GET /basic/get' => function () {
		return [200, 'CANHAZHTTPGET'];
	},
	'POST /basic/post' => function () {
		return [200, (isset($_POST['greeting']) ? $_POST['greeting'] : '') . ' back'];
	},
	'GET /basic/errors/crash' => function () {
		return [500, 'The Server Exploded'];
	},
];

$route = $_SERVER['REQUEST_METHOD'] . ' ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$handler = isset($routes[$route]) ? $routes[$route] : function () {
	return [404, 'Resource Not Found'];
};

list($status, $body) = $handler();

http_response_code($status);
header('Content-Type: text/plain');
echo $body;
