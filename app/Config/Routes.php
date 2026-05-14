<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. ROUTE AUTH (LOGIN & LOGOUT) ---
$routes->get('/', 'Auth::login'); // Biar pas buka web langsung muncul login
$routes->get('login', 'Auth::login');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login_action', 'Auth::login_action');
$routes->get('logout', 'Auth::logout');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('auth/reset/(:any)', 'Auth::force_reset/$1');
$routes->get('auth/reset', 'Auth::force_reset'); // Route sakti buat reset password

// --- 2. ROUTE DASHBOARD / ADMIN ---
$routes->get('admin', 'Dashboard::index');
$routes->post('admin/save', 'Dashboard::save'); 
$routes->post('admin/update/(:num)', 'Dashboard::update/$1');
$routes->get('admin/delete/(:num)', 'Dashboard::delete/$1');