<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->post('api/register', 'Api\AuthController::register');
$routes->post('api/login', 'Api\AuthController::login');

$routes->options('api/register', static function () {
    return service('response')->setStatusCode(200);
});
$routes->options('api/login', static function () {
    return service('response')->setStatusCode(200);
});
$routes->get('api/hotels', 'Api\HotelController::index');
$routes->get('api/hotels/(:num)', 'Api\HotelController::show/$1');
$routes->get('api/rooms', 'Api\RoomController::index');
$routes->get('api/rooms/(:num)', 'Api\RoomController::show/$1');
$routes->post('api/bookings', 'Api\BookingController::create', ['filter' => 'jwtauth']);
$routes->get('api/bookings', 'Api\BookingController::index', ['filter' => 'jwtauth']);

$routes->options('api/bookings', static function () {
    return service('response')->setStatusCode(200);
});
$routes->post('api/payments', 'Api\PaymentController::create', ['filter' => 'jwtauth']);
$routes->options('api/payments', static function () {
    return service('response')->setStatusCode(200);
});
$routes->post('api/hotels', 'Api\HotelController::create', ['filter' => 'jwtauth']);
$routes->options('api/hotels', static function () {
    return service('response')->setStatusCode(200);
});
$routes->delete('api/hotels/(:num)', 'Api\HotelController::delete/$1', ['filter' => 'jwtauth']);
$routes->put('api/bookings/(:num)', 'Api\BookingController::updateStatus/$1', ['filter' => 'jwtauth']);
$routes->get('api/dashboard', 'Api\DashboardController::summary', ['filter' => 'jwtauth']);
$routes->get('api/favorites', 'Api\FavoriteController::index', ['filter' => 'jwtauth']);
$routes->post('api/favorites', 'Api\FavoriteController::create', ['filter' => 'jwtauth']);
$routes->delete('api/favorites/(:num)', 'Api\FavoriteController::delete/$1', ['filter' => 'jwtauth']);
$routes->options('api/favorites', static function () {
    return service('response')->setStatusCode(200);
});
$routes->post('api/change-password', 'Api\AuthController::changePassword', ['filter' => 'jwtauth']);
$routes->options('api/change-password', static function () {
    return service('response')->setStatusCode(200);
});
$routes->get('api/notifications', 'Api\NotificationController::index', ['filter' => 'jwtauth']);
$routes->put('api/notifications/(:num)/read', 'Api\NotificationController::markRead/$1', ['filter' => 'jwtauth']);
$routes->get('api/reviews/(:num)', 'Api\ReviewController::index/$1');
$routes->post('api/reviews', 'Api\ReviewController::create', ['filter' => 'jwtauth']);
$routes->delete('api/reviews/(:num)', 'Api\ReviewController::delete/$1', ['filter' => 'jwtauth']);
$routes->options('api/reviews', static function () {
    return service('response')->setStatusCode(200);
});
$routes->post('api/forgot-password', 'Api\AuthController::forgotPassword');
$routes->post('api/reset-password', 'Api\AuthController::resetPassword');
$routes->options('api/forgot-password', static function () {
    return service('response')->setStatusCode(200);
});
$routes->options('api/reset-password', static function () {
    return service('response')->setStatusCode(200);
});
$routes->post('api/rooms', 'Api\RoomController::create', ['filter' => 'jwtauth']);
$routes->delete('api/rooms/(:num)', 'Api\RoomController::delete/$1', ['filter' => 'jwtauth']);
$routes->options('api/rooms', static function () {
    return service('response')->setStatusCode(200);
});