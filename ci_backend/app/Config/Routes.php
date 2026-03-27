<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// 🔥 YOUR CUSTOM ROUTES (yaha likho)
$routes->post('register', 'Auth::register');
$routes->post('login', 'Auth::login');
$routes->get('dashboard', 'Auth::dashboard', ['filter' => 'auth']);