<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =============================================
// GUEST ROUTES (Dapat diakses tanpa login)
// =============================================
$routes->get('/', 'HomeController::index');
$routes->get('/about', 'HomeController::about');
$routes->get('/programs', 'HomeController::programs');
$routes->get('/blog', 'HomeController::blog');
$routes->get('/blog/(:num)', 'HomeController::blogDetail/$1');

// =============================================
// AUTH ROUTES (Halaman login - hanya untuk guest)
// =============================================
$routes->get('/login', 'AuthController::index', ['filter' => 'guest']);
$routes->post('/login', 'AuthController::doLogin', ['filter' => 'guest']);
$routes->get('/logout', 'AuthController::logout');

// =============================================
// ADMIN ROUTES (Harus login sebagai admin)
// =============================================
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('dashboard', 'AdminController::index');
    $routes->get('dashboard', 'AdminController::index');
    $routes->get('members', 'AdminController::members');
    $routes->get('activities', 'AdminController::activities');
    $routes->get('settings', 'AdminController::settings');
});
