<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===============================
// PUBLIC
// ===============================
$routes->get('/', 'Auth::login');

$routes->get('/register', 'Auth::register');
$routes->post('/register/process', 'Auth::processRegister');

$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::processLogin');

$routes->get('/logout', 'Auth::logout');


// ===============================
// ADMIN ONLY
// ===============================
$routes->group('', ['filter' => ['auth', 'role:admin']], function ($routes) {

    $routes->get('/mobil', 'Mobil::index');

    $routes->get('/mobil/create', 'Mobil::create');
    $routes->post('/mobil/store', 'Mobil::store');

    $routes->get('/mobil/edit/(:num)', 'Mobil::edit/$1');
    $routes->post('/mobil/update/(:num)', 'Mobil::update/$1');
    $routes->get('/mobil/delete/(:num)', 'Mobil::delete/$1');
});


// ===============================
// ADMIN & CUSTOMER
// ===============================
$routes->group('', ['filter' => ['auth', 'role:admin,customer']], function ($routes) {

    // Transaksi
    $routes->get('/transaksi', 'Transaksi::index');
});


// ===============================
// CUSTOMER ONLY
// ===============================
$routes->group('', ['filter' => ['auth', 'role:customer']], function ($routes) {

    $routes->post('/transaksi/store', 'Transaksi::store');

    $routes->get('/pembayaran/(:num)', 'Pembayaran::index/$1');
    $routes->post('/pembayaran/store', 'Pembayaran::store');
});