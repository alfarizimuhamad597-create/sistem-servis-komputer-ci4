<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Pengguna::index');

//Menjalankan Dashboard
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

// Routes Pengguna
$routes->group('pengguna', function($routes) {
    $routes->get('/', 'Pengguna::index');
    $routes->get('create', 'Pengguna::create');
    $routes->post('store', 'Pengguna::store');
    $routes->get('edit/(:num)', 'Pengguna::edit/$1');
    $routes->post('update/(:num)', 'Pengguna::update/$1');
    $routes->get('delete/(:num)', 'Pengguna::delete/$1');
});

// Routes Teknisi
$routes->group('teknisi', function($routes) {
    $routes->get('/', 'Teknisi::index');
    $routes->get('create', 'Teknisi::create');
    $routes->post('store', 'Teknisi::store');
    $routes->get('edit/(:num)', 'Teknisi::edit/$1');
    $routes->post('update/(:num)', 'Teknisi::update/$1');
    $routes->get('delete/(:num)', 'Teknisi::delete/$1');
});

// Routes Suku Cadang
$routes->group('suku-cadang', function($routes) {
    $routes->get('/', 'SukuCadang::index');
    $routes->get('create', 'SukuCadang::create');
    $routes->post('store', 'SukuCadang::store');
    $routes->get('edit/(:num)', 'SukuCadang::edit/$1');
    $routes->post('update/(:num)', 'SukuCadang::update/$1');
    $routes->get('delete/(:num)', 'SukuCadang::delete/$1');
});

// Routes Pelanggan
$routes->group('pelanggan', function($routes) {
    $routes->get('/', 'Pelanggan::index');
    $routes->get('create', 'Pelanggan::create');
    $routes->post('store', 'Pelanggan::store');
    $routes->get('edit/(:num)', 'Pelanggan::edit/$1');
    $routes->post('update/(:num)', 'Pelanggan::update/$1');
    $routes->get('delete/(:num)', 'Pelanggan::delete/$1');
});

// Routes Perangkat
$routes->group('perangkat', function($routes) {
    $routes->get('/', 'Perangkat::index');
    $routes->get('create', 'Perangkat::create');
    $routes->post('store', 'Perangkat::store');
    $routes->get('edit/(:num)', 'Perangkat::edit/$1');
    $routes->post('update/(:num)', 'Perangkat::update/$1');
    $routes->get('delete/(:num)', 'Perangkat::delete/$1');
});

