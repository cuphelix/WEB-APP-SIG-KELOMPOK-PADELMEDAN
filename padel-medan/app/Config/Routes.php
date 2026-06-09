<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'PadelController::index');
$routes->get('/maps', 'PadelController::maps');
$routes->get('/about', 'PadelController::about');
$routes->get('/list', 'PadelController::list');
$routes->get('api/kecamatan', 'PadelController::kecamatan');
$routes->get('api/lapangan', 'PadelController::apiLapangan');
$routes->get('api/kecamatan', 'PadelController::kecamatan');
