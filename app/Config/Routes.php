<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */


// Halaman Utama Katalog Buku (Bisa diakses tamu & member)
//$routes->get('/', 'HomeController::index');
$routes->get('/', 'HomeController::index', ['filter' => 'visitor']);

// Dashboard User / Siswa
$routes->group('member', ['filter' => 'role:user,admin,superadmin'], function ($routes) {
    $routes->get('dashboard', 'MemberDashboardController::index');
});

// Halaman baca flipbook
$routes->get('buku/(:segment)', 'HomeController::detail/$1');
$routes->get('download/(:segment)', 'DownloadController::book/$1');
$routes->get('baca/live-config', 'BookReaderController::getLiveReaderConfig');
$routes->get('baca/(:segment)', 'BookReaderController::read/$1');

// Endpoint stream PDF (mencegah akses langsung ke folder file)
$routes->get('stream-pdf/(:segment)', 'BookReaderController::streamPdf/$1');

// Endpoint AJAX untuk menyimpan halaman terakhir yang dibaca (khusus user login)
$routes->post('baca/save-progress', 'BookReaderController::saveProgress');

// Autentikasi
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Dashboard User / Siswa (Wajib Login)
$routes->group('member', ['filter' => 'role:user,admin,superadmin'], function ($routes) {
    $routes->get('dashboard', 'MemberDashboardController::index');
    $routes->post('bookmark/toggle/(:num)', 'MemberDashboardController::toggleBookmark/$1');
    $routes->post('profile/update', 'MemberDashboardController::updateProfile');
});

// Dashboard Admin & Superadmin
$routes->group('admin', ['filter' => 'role:admin,superadmin'], function ($routes) {
    $routes->get('dashboard', 'AdminDashboardController::index');
    
    // Kelola Buku
    $routes->post('books/store', 'AdminDashboardController::storeBook');
    $routes->post('books/update/(:num)', 'AdminDashboardController::updateBook/$1');
    $routes->get('books/delete/(:num)', 'AdminDashboardController::deleteBook/$1');
    
    // Kelola Kategori (Tambah, Edit, Hapus)
    $routes->post('categories/store', 'AdminDashboardController::storeCategory');
    $routes->post('categories/update/(:num)', 'AdminDashboardController::updateCategory/$1');
    $routes->get('categories/delete/(:num)', 'AdminDashboardController::deleteCategory/$1');
    
    // Kelola User & Admin
    $routes->get('users/toggle/(:num)', 'AdminDashboardController::toggleUserStatus/$1');
    $routes->post('users/role/(:num)', 'AdminDashboardController::updateUserRole/$1');
    $routes->get('users/reset-password/(:num)', 'AdminDashboardController::resetUserPassword/$1');

    // Log & Maintenance
    $routes->post('maintenance/clear-sessions', 'AdminDashboardController::clearSessions');
    $routes->post('maintenance/clear-system-logs', 'AdminDashboardController::clearSystemLogs');
    $routes->post('maintenance/clear-db-logs', 'AdminDashboardController::clearDbLogs');   

    $routes->post('books/bulk-delete', 'AdminDashboardController::bulkDeleteBooks');
    
});
