<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main');
$routes->get('page2', 'Main::page2');
$routes->get('page', 'Main::page');
$routes->get('page3', 'Main::page3');