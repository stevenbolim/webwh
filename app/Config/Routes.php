<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'UserController::login');
$routes->setDefaultNamespace('App\Controllers');
$routes->get('/login', 'UserController::login');
$routes->post('/login', 'UserController::auth');
$routes->get('/logout', 'UserController::logout');
$routes->get('/register', 'UserController::register');
$routes->post('/register', 'UserController::store');

// Forgot / Reset password — OTP flow
$routes->get('/forgot-password', 'UserController::forgotPassword');
$routes->post('/forgot-password', 'UserController::sendOtp');
$routes->get('/verify-otp', 'UserController::verifyOtpForm');
$routes->post('/verify-otp', 'UserController::verifyOtp');
$routes->get('/reset-password', 'UserController::showResetPassword');
$routes->post('/reset-password', 'UserController::resetPassword');
$routes->get('/captcha', 'UserController::captcha');
$routes->get('/verify-staff/(:segment)', 'UserController::verifyStaff/$1');

// Dashboard route, pastikan hanya diakses jika sudah login
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/dashboard/pivot-details', 'Dashboard::pivotDetails', ['filter' => 'auth']);
$routes->get('/dashboard/catalog-summary', 'Dashboard::catalogSummary', ['filter' => 'auth']);
$routes->get('/api/notifications', 'Dashboard::notifications', ['filter' => 'auth']);
$routes->get('/dashboard/materials', 'DashboardController::materialOverview');
$routes->get('/dashboard/prediction', 'DashboardController::prediction');

$routes->get('/users', 'Users::index');
$routes->get('/materials', 'Materials::index');
$routes->get('/inwh', 'Inwh::index');
$routes->get('/distribution', 'Distribution::index');
$routes->get('/warehouses', 'Warehouses::index');

$routes->get('/materials', 'Materials::index');
$routes->get('/materials/create', 'Materials::create');
$routes->post('/materials/store', 'Materials::store');
$routes->get('/materials/view/(:num)', 'Materials::view/$1');
$routes->get('/materials/edit/(:num)', 'Materials::edit/$1');
$routes->post('/materials/update/(:num)', 'Materials::update/$1');
$routes->post('/materials/delete/(:num)', 'Materials::delete/$1');
$routes->post('/materials/request/(:num)', 'Materials::requestMaterial/$1');
$routes->post('/materials/request-approve/(:num)', 'Materials::approveRequest/$1');
$routes->post('/materials/request-reject/(:num)', 'Materials::rejectRequest/$1');
$routes->get('/materials/getByQr/(:segment)', 'Materials::getByQr/$1');
$routes->get('/materials/print/(:num)', 'Materials::print/$1', ['filter' => 'auth']);
$routes->get('/materials/print-label/(:num)', 'Materials::printLabel/$1', ['filter' => 'auth']);
$routes->get('/materials/stock-take', 'Materials::stockTake', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/users', 'User::index');
    $routes->get('/users/create', 'User::create');
    $routes->post('/users/store', 'User::store');
    $routes->get('/users/edit/(:num)', 'User::edit/$1');
    $routes->post('/users/update/(:num)', 'User::update/$1');
    $routes->post('/users/delete/(:num)', 'User::delete/$1');
    $routes->get('/users/pending', 'UserController::pending');
    $routes->get('/users/approve/(:num)', 'UserController::approve/$1');
    $routes->get('/users/reject/(:num)', 'UserController::reject/$1');
});

$routes->get('/inwh', 'Inwh::index');
$routes->get('/inwh/log', 'Inwh::log');
$routes->get('/inwh/create', 'Inwh::create');
$routes->post('/inwh/store', 'Inwh::store');
$routes->get('/inwh/view/(:num)', 'Inwh::view/$1');
$routes->get('/inwh/edit/(:num)', 'Inwh::edit/$1');
$routes->post('/inwh/update/(:num)', 'Inwh::update/$1');
$routes->post('/inwh/delete/(:num)', 'Inwh::delete/$1');
$routes->post('/inwh/shift/(:num)', 'Inwh::shift/$1');
$routes->post('/inwh/shiftAll', 'Inwh::shiftAll');
$routes->get('/inwh/print/(:num)', 'Inwh::print/$1', ['filter' => 'auth']);
$routes->get('/inwh/print-log/(:num)', 'Inwh::printLog/$1', ['filter' => 'auth']);

$routes->get('/distribution', 'Distribution::index');
$routes->get('/distribution/create', 'Distribution::create');
$routes->post('/distribution/store', 'Distribution::store');
$routes->get('/distribution/view/(:num)', 'Distribution::view/$1');
$routes->get('/distribution/edit/(:num)', 'Distribution::edit/$1');
$routes->post('/distribution/update/(:num)', 'Distribution::update/$1');
$routes->post('/distribution/delete/(:num)', 'Distribution::delete/$1');
$routes->post('/distribution/approve/(:num)', 'Distribution::approve/$1');
$routes->post('/distribution/reject/(:num)', 'Distribution::reject/$1');
$routes->get('/distribution/getMaterial/(:segment)', 'Distribution::getMaterial/$1');
$routes->get('/distribution/print/(:num)', 'Distribution::print/$1', ['filter' => 'auth']);
$routes->post('/distribution/rates', 'Distribution::rates');
$routes->get('/distribution/rates', 'Distribution::rates');
$routes->get('/distribution/track/(:num)', 'Distribution::track/$1');
$routes->post('/distribution/receive/(:num)', 'Distribution::receive/$1');

$routes->get('/warehouses', 'Warehouses::index');
$routes->get('/warehouses/create', 'Warehouses::create');
$routes->post('/warehouses/store', 'Warehouses::store');
$routes->get('/warehouses/edit/(:num)', 'Warehouses::edit/$1');
$routes->post('/warehouses/update/(:num)', 'Warehouses::update/$1');
$routes->get('/warehouses/delete/(:num)', 'Warehouses::delete/$1');

$routes->get('/profile', 'Profile::index', ['filter' => 'auth']);
$routes->get('/profile/print-id-card', 'Profile::printIdCard', ['filter' => 'auth']);
$routes->post('/profile/updatePassword', 'Profile::updatePassword', ['filter' => 'auth']);
$routes->post('/profile/updatePhoto', 'Profile::updatePhoto', ['filter' => 'auth']);

// VISTA Chat routes
$routes->group('chat', ['filter' => 'auth'], function($routes) {
    $routes->get('', 'Chat::index');
    $routes->get('getMessages/(:num)', 'Chat::getMessages/$1');
    $routes->post('sendMessage', 'Chat::sendMessage');
    $routes->get('unreadCount', 'Chat::unreadCount');
});

$routes->get('/prediction', 'PredictionController::index');
$routes->get('/prediction/create', 'PredictionController::create');
$routes->post('/prediction/store', 'PredictionController::store');
$routes->get('/prediction/recommend', 'PredictionController::recommend');
$routes->get('/prediction/edit/(:num)', 'PredictionController::edit/$1');
$routes->post('/prediction/update/(:num)', 'PredictionController::update/$1');
$routes->post('/prediction/delete/(:num)', 'PredictionController::delete/$1');

// Technician Material Request routes
$routes->group('request', ['filter' => 'auth'], function($routes) {
    $routes->get('', 'RequestController::index');
    $routes->get('kpi', 'RequestController::kpi');
    $routes->get('print-kpi', 'RequestController::printKpi');
    $routes->get('create', 'RequestController::create');
    $routes->post('store', 'RequestController::store');
    $routes->get('approve/(:num)', 'RequestController::approve/$1');
    $routes->get('reject/(:num)', 'RequestController::reject/$1');
    $routes->get('getMaterialsByBranch/(:num)', 'RequestController::getMaterialsByBranch/$1');
    $routes->get('getMaterialsByWarehouse/(:num)', 'RequestController::getMaterialsByWarehouse/$1');
    $routes->get('print/(:num)', 'RequestController::print/$1');
});

// Catalog routes
$routes->group('catalog', ['filter' => 'auth'], function($routes) {
    $routes->get('', 'Catalog::index');
    $routes->get('create', 'Catalog::create');
    $routes->post('store', 'Catalog::store');
    $routes->get('edit/(:num)', 'Catalog::edit/$1');
    $routes->post('update/(:num)', 'Catalog::update/$1');
    $routes->post('delete/(:num)', 'Catalog::delete/$1');
    $routes->get('get-detail/(:any)', 'Catalog::getDetail/$1');
});

// Route untuk mengakses file uploads
$routes->get('writable/uploads/(:segment)', function ($filename) {
    $path = WRITEPATH . 'uploads/' . $filename;
    if (!file_exists($path)) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
    // Perbaiki: fallback jika mime_content_type tidak tersedia
    if (function_exists('mime_content_type')) {
        $mime = mime_content_type($path);
    } else {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
        ][$ext] ?? 'application/octet-stream';
    }
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
});
