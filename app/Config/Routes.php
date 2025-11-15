<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman CV Routes
$routes->get('/', 'CvController::index');
$routes->get('pendidikan', 'CvController::pendidikan');
$routes->get('pengalaman', 'CvController::pengalaman');
$routes->get('skills', 'CvController::skills');

// Utility Route - Clear Cache
$routes->get('clear-cache', 'CvController::clearCache');
