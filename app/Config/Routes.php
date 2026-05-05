<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home/Public Dashboard
$routes->get('/', 'DashboardController::index');
$routes->get('dashboard', 'DashboardController::index');

// Auth
$routes->get('login', 'AuthController::login');
$routes->post('login/auth', 'AuthController::auth');
$routes->get('logout', 'AuthController::logout');
$routes->get('register', 'AuthController::register');
$routes->post('register/store', 'AuthController::store');
$routes->get('forgot-password', 'AuthController::forgot_password');
$routes->post('forgot-password/request', 'AuthController::reset_password_request');

// Filter Auth Group
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Categories
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->get('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Books
    $routes->get('books', 'BookController::index');
    $routes->get('books/show/(:num)', 'BookController::show/$1');
    $routes->get('books/create', 'BookController::create');
    $routes->post('books/store', 'BookController::store');
    $routes->get('books/edit/(:num)', 'BookController::edit/$1');
    $routes->post('books/update/(:num)', 'BookController::update/$1');
    $routes->get('books/delete/(:num)', 'BookController::delete/$1');

    // Members
    $routes->get('members', 'MemberController::index');
    $routes->get('members/show/(:num)', 'MemberController::show/$1');
    $routes->get('members/create', 'MemberController::create');
    $routes->post('members/store', 'MemberController::store');
    $routes->get('members/edit/(:num)', 'MemberController::edit/$1');
    $routes->post('members/update/(:num)', 'MemberController::update/$1');
    $routes->get('members/delete/(:num)', 'MemberController::delete/$1');

    // Borrowings
    $routes->get('borrowings', 'BorrowingController::index');
    $routes->get('borrowings/show/(:num)', 'BorrowingController::show/$1');
    $routes->get('borrowings/create', 'BorrowingController::create');
    $routes->post('borrowings/store', 'BorrowingController::store');
    $routes->get('borrowings/edit/(:num)', 'BorrowingController::edit/$1');
    $routes->post('borrowings/update/(:num)', 'BorrowingController::update/$1');
    $routes->get('borrowings/delete/(:num)', 'BorrowingController::delete/$1');
    $routes->get('borrowings/return/(:num)', 'BorrowingController::return_book/$1');

    // Payments
    $routes->get('payments', 'PaymentController::index');
    $routes->get('payments/show/(:num)', 'PaymentController::show/$1');
    $routes->get('payments/create', 'PaymentController::create');
    $routes->get('payments/create/(:num)', 'PaymentController::create/$1');
    $routes->post('payments/store', 'PaymentController::store');
    $routes->get('payments/edit/(:num)', 'PaymentController::edit/$1');
    $routes->post('payments/update/(:num)', 'PaymentController::update/$1');
    $routes->get('payments/delete/(:num)', 'PaymentController::delete/$1');
});
