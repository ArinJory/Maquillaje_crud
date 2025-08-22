<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tarea', 'Maquillaje::index');

$routes->get('productos', 'ProductoController::index');
$routes->get('productos/create', 'ProductoController::create');
$routes->post('productos/store', 'ProductoController::store');
$routes->get('productos/edit/(:num)', 'ProductoController::edit/$1');
$routes->post('productos/update/(:num)', 'ProductoController::update/$1');
$routes->get('productos/delete/(:num)', 'ProductoController::delete/$1');

