<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Katalog & Produk
$routes->get('katalog', 'ProductController::catalog');
$routes->get('produk/(:segment)', 'ProductController::detail/$1');

// Keranjang
$routes->get('keranjang', 'CartController::index');
$routes->get('keranjang/tambah/(:segment)', 'CartController::add/$1');
$routes->post('keranjang/tambah', 'CartController::add');
$routes->post('keranjang/update', 'CartController::update');
$routes->get('keranjang/hapus/(:segment)', 'CartController::remove/$1');
$routes->post('keranjang/checkout', 'CartController::proceedToCheckout');

// Checkout & Pesanan
$routes->get('checkout', 'OrderController::checkout');
$routes->post('checkout/proses', 'OrderController::processPayment');
$routes->get('konfirmasi-pembayaran', 'OrderController::confirmation');
$routes->get('konfirmasi-pembayaran/(:segment)', 'OrderController::confirmation/$1');
$routes->get('pesanan', 'OrderController::history');

// Layanan
$routes->get('kustomisasi-grafir', 'ServiceController::engraving');
$routes->get('purna-jual', 'ServiceController::afterSales');
$routes->post('purna-jual/ajukan', 'ServiceController::submitTicket');

// Autentikasi & Profil
$routes->get('login', 'AuthController::loginForm');
$routes->post('auth/login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('auth/register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');
$routes->get('profil', 'AuthController::profile');
$routes->post('profil/update', 'AuthController::updateProfile');

// Panel Admin
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'AdminController::dashboard');
    $routes->get('pesanan', 'AdminController::orders');
    $routes->post('pesanan/validasi/(:num)', 'AdminController::validatePayment/$1');
    $routes->post('pesanan/tolak/(:num)', 'AdminController::rejectPayment/$1');
    $routes->post('pesanan/status/(:num)', 'AdminController::updateOrderStatus/$1');

    $routes->get('produk', 'AdminController::products');
    $routes->get('produk/tambah', 'AdminController::productForm');
    $routes->get('produk/edit/(:num)', 'AdminController::productForm/$1');
    $routes->post('produk/simpan', 'AdminController::saveProduct');
    $routes->post('produk/hapus/(:num)', 'AdminController::deleteProduct/$1');

    $routes->get('layanan', 'AdminController::tickets');
    $routes->post('layanan/update/(:num)', 'AdminController::updateTicket/$1');
    $routes->get('pengguna', 'AdminController::users');
});
