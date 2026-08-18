<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::registerPost', ['filter' => 'csrf']);
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::loginPost', ['filter' => 'csrf']);
$routes->get('/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index');
$routes->group('student', ['filter' => 'role:student'], function ($routes) {
    $routes->get('dashboard', 'Student\Dashboard::index');
    $routes->get('profile', 'Student\Profile::index');
    $routes->post('profile', 'Student\Profile::save', ['filter' => 'csrf']);
    $routes->get('resume', 'Student\Resume::index');
    $routes->get('jobs', 'Student\Jobs::index');
    $routes->get('jobs/(:num)', 'Student\Jobs::show/$1');
    $routes->post('jobs/apply/(:num)', 'Student\Jobs::apply/$1', ['filter' => 'csrf']);
    $routes->get('applications', 'Student\Applications::index');
});

$routes->group('company', ['filter' => 'role:company'], function ($routes) {
    $routes->get('dashboard', 'Company\Dashboard::index');
    $routes->get('profile', 'Company\Profile::index');
    $routes->post('profile', 'Company\Profile::save', ['filter' => 'csrf']);
    $routes->get('jobs', 'Company\Jobs::index');
    $routes->get('jobs/create', 'Company\Jobs::create');
    $routes->get('jobs/new', 'Company\Jobs::create');
    $routes->post('jobs', 'Company\Jobs::store', ['filter' => 'csrf']);
    $routes->get('jobs/edit/(:num)', 'Company\Jobs::edit/$1');
    $routes->post('jobs/update/(:num)', 'Company\Jobs::update/$1', ['filter' => 'csrf']);
    $routes->post('jobs/delete/(:num)', 'Company\Jobs::delete/$1', ['filter' => 'csrf']);
    $routes->get('applications', 'Company\Applications::index');
    $routes->post('applications/status/(:num)', 'Company\Applications::updateStatus/$1', ['filter' => 'csrf']);
});

$routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('students', 'Admin\Students::index');
    $routes->get('students/(:num)', 'Admin\Students::show/$1');
    $routes->post('students/delete/(:num)', 'Admin\Students::delete/$1', ['filter' => 'csrf']);
    $routes->get('companies', 'Admin\Companies::index');
    $routes->get('companies/(:num)', 'Admin\Companies::show/$1');
    $routes->post('companies/status/(:num)', 'Admin\Companies::updateStatus/$1', ['filter' => 'csrf']);
    $routes->post('companies/delete/(:num)', 'Admin\Companies::delete/$1', ['filter' => 'csrf']);
    $routes->get('jobs', 'Admin\Jobs::index');
    $routes->post('jobs/delete/(:num)', 'Admin\Jobs::delete/$1', ['filter' => 'csrf']);
    $routes->get('applications', 'Admin\Applications::index');
});
