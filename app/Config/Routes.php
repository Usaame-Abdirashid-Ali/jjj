<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AuthController::login');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->get('logout', 'AuthController::logout', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('pos', 'POSController::index');
    $routes->get('pos/search', 'POSController::search');

    $routes->post('pos/cart/add', 'POSController::addToCart');
    $routes->post('pos/cart/update', 'POSController::updateCart');
    $routes->post('pos/cart/remove', 'POSController::removeFromCart');

    $routes->post('pos/checkout', 'POSController::checkout');
    $routes->match(['get', 'post'], 'pos/cancel', 'POSController::cancel');

    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
    $routes->post('profile/password', 'ProfileController::changePassword');

    $routes->get('notifications', 'NotificationsController::index');
$routes->post('notifications/read/(:num)', 'NotificationsController::markRead/$1');
$routes->post('notifications/read-all', 'NotificationsController::markAllRead');
$routes->post('notifications/delete/(:num)', 'NotificationsController::delete/$1');
});

$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'DashboardController::index', ['filter' => 'role:Admin']);

    $routes->get('users', 'UsersController::index', ['filter' => 'role:Admin']);
    $routes->get('users/create', 'UsersController::create', ['filter' => 'role:Admin']);
    $routes->post('users/store', 'UsersController::store', ['filter' => 'role:Admin']);
    $routes->get('users/edit/(:num)', 'UsersController::edit/$1', ['filter' => 'role:Admin']);
    $routes->post('users/update/(:num)', 'UsersController::update/$1', ['filter' => 'role:Admin']);
    $routes->post('users/delete/(:num)', 'UsersController::delete/$1', ['filter' => 'role:Admin']);

    $routes->get('products', 'ProductsController::index', ['filter' => 'role:Admin']);
    $routes->get('products/create', 'ProductsController::create', ['filter' => 'role:Admin']);
    $routes->post('products/store', 'ProductsController::store', ['filter' => 'role:Admin']);
    $routes->get('products/edit/(:num)', 'ProductsController::edit/$1', ['filter' => 'role:Admin']);
    $routes->post('products/update/(:num)', 'ProductsController::update/$1', ['filter' => 'role:Admin']);
    $routes->post('products/delete/(:num)', 'ProductsController::delete/$1', ['filter' => 'role:Admin']);

    $routes->get('categories', 'CategoriesController::index', ['filter' => 'role:Admin']);
    $routes->post('categories/store', 'CategoriesController::store', ['filter' => 'role:Admin']);
    $routes->post('categories/update/(:num)', 'CategoriesController::update/$1', ['filter' => 'role:Admin']);
    $routes->post('categories/delete/(:num)', 'CategoriesController::delete/$1', ['filter' => 'role:Admin']);

    $routes->get('sales', 'SalesController::index', ['filter' => 'role:Admin']);
    $routes->get('sales/view/(:num)', 'SalesController::view/$1', ['filter' => 'role:Admin']);
    $routes->post('sales/status/(:num)', 'SalesController::updateStatus/$1', ['filter' => 'role:Admin']);

    $routes->get('sales/invoice/pdf/(:num)', 'SalesController::invoicePdf/$1', ['filter' => 'role:Admin']);

    $routes->get('reports/sales', 'ReportsController::sales', ['filter' => 'role:Admin']);
    $routes->get('reports/low-stock', 'ReportsController::lowStock', ['filter' => 'role:Admin']);

    $routes->get('export/sales/pdf', 'ExportsController::salesPdf', ['filter' => 'role:Admin']);
    $routes->get('export/sales/excel', 'ExportsController::salesExcel', ['filter' => 'role:Admin']);
    $routes->get('export/products/excel', 'ExportsController::productsExcel', ['filter' => 'role:Admin']);
    $routes->get('export/low-stock/pdf', 'ExportsController::lowStockPdf', ['filter' => 'role:Admin']);
    $routes->get('export/low-stock/excel', 'ExportsController::lowStockExcel', ['filter' => 'role:Admin']);

    $routes->get('settings', 'SettingsController::index', ['filter' => 'role:Admin']);
    $routes->post('settings/update', 'SettingsController::update', ['filter' => 'role:Admin']);
});