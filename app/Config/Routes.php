
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Konfigurasi dasar
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Barang');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// =====================================
// ROUTE PUBLIK (TANPA LOGIN)
// =====================================

// Halaman utama
$routes->get('/', 'Barang::index');

// Daftar barang
$routes->get('barang', 'Barang::index');

// Detail barang
$routes->get('barang/detail/(:num)', 'Barang::detail/$1');

// =====================================
// ROUTE LOGIN
// =====================================

$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');

// =====================================
// ROUTE ADMINISTRATOR
// =====================================

// Dashboard administrator
$routes->get('dashboard', 'Dashboard::index', [
    'filter' => 'auth'
]);

// CRUD barang khusus administrator
$routes->group('barang', ['filter' => 'auth'], static function ($routes) {

    // Tambah barang
    $routes->get('tambah', 'Barang::tambah');

    // Simpan barang
    $routes->post('simpan', 'Barang::simpan');

    // Edit barang
    $routes->get('edit/(:num)', 'Barang::edit/$1');

    // Update barang
    $routes->post('update/(:num)', 'Barang::update/$1');

    // Hapus barang
    $routes->post('hapus/(:num)', 'Barang::hapus/$1');

});

// =====================================
// LOGOUT
// =====================================

$routes->get('logout', 'Auth::logout', [
    'filter' => 'auth'
]);
