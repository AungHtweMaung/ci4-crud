<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/test', function () {
    return "Hello World!";
});

$routes->resource('posts', ['controller' => 'PostController']);
