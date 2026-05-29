<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('/login', 'Auth::login');

$routes->post('/process-login', 'Auth::processLogin');

$routes->get('/dashboard', 'Dashboard::index');

$routes->get('/logout', 'Auth::logout');


// ================= MATERIAL =================

$routes->get('/materials', 'Material::index');

$routes->get('/materials/create', 'Material::create');

$routes->post('/materials/store', 'Material::store');

$routes->get('/materials/delete/(:num)', 'Material::delete/$1');

$routes->get('/materials/edit/(:num)', 'Material::edit/$1');

$routes->post('/materials/update/(:num)', 'Material::update/$1');



// ================= CRAFT =================

$routes->get('/craft', 'Craft::index');

$routes->get('/craft/create', 'Craft::create');

$routes->post('/craft/store', 'Craft::store');

$routes->get('/craft/delete/(:num)', 'Craft::delete/$1');


// ================= STORE =================

$routes->get('/store', 'Store::index');

$routes->get('/store/create', 'Store::create');

$routes->post('/store/store', 'Store::store');

$routes->get('/store/edit/(:num)', 'Store::edit/$1');

$routes->post('/store/update/(:num)', 'Store::update/$1');

$routes->get('/store/delete/(:num)', 'Store::delete/$1');




$routes->get('/trace/(:num)', 'Trace::index/$1');