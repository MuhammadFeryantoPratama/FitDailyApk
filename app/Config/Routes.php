<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
|--------------------------------------------------------------------------
| Default Route
|--------------------------------------------------------------------------
*/

$routes->get('/', 'Auth::login');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

$routes->get('/login', 'Auth::login');
$routes->post('/loginProcess', 'Auth::loginProcess');

$routes->get('/register', 'Auth::register');
$routes->post('/registerProcess', 'Auth::registerProcess');

$routes->get('/logout', 'Auth::logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

$routes->get('/dashboard', 'Dashboard::index');

/*
|--------------------------------------------------------------------------
| WORKOUT
|--------------------------------------------------------------------------
*/

$routes->get('/workout', 'Workout::index');

$routes->get('/workout/create', 'Workout::create');
$routes->post('/workout/store', 'Workout::store');

$routes->get('/workout/edit/(:num)', 'Workout::edit/$1');
$routes->post('/workout/update/(:num)', 'Workout::update/$1');

$routes->get('/workout/delete/(:num)', 'Workout::delete/$1');

/*
|--------------------------------------------------------------------------
| PROGRESS
|--------------------------------------------------------------------------
*/

$routes->get('/progress', 'Progress::index');
$routes->post('/progress/store', 'Progress::store');
$routes->get('/progress/delete/(:num)', 'Progress::delete/$1');

/*
|--------------------------------------------------------------------------
| PAKET WORKOUT
|--------------------------------------------------------------------------
*/

$routes->get('/paket', 'Paket::index');
$routes->get('/paket/detail/(:num)', 'Paket::detail/$1');
$routes->get('/paket/commit/(:num)', 'Paket::commit/$1');
$routes->get('/paket/commitment', 'Paket::commitment');
$routes->post('/paket/checkin', 'Paket::checkin');
$routes->get('/paket/cancel', 'Paket::cancel');

/*
|--------------------------------------------------------------------------
| LEADERBOARD
|--------------------------------------------------------------------------
*/

$routes->get('/leaderboard', 'Leaderboard::index');

/*
|--------------------------------------------------------------------------
| CONTACT
|--------------------------------------------------------------------------
*/

$routes->get('/contact', 'Contact::index');