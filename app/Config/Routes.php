<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');


$routes->get('/student', 'StudentController::index');
$routes->post('student/add', 'StudentController::add');
$routes->get('student/fetch', 'StudentController::fetchAll');
$routes->post('student/getSubjects', 'StudentController::getSubjects');
$routes->get('student/edit/(:num)', 'StudentController::edit/$1');
$routes->get('student/delete/(:num)', 'StudentController::delete/$1');
$routes->get('student/detail/(:num)', 'StudentController::detail/$1');
$routes->post('student/update', 'StudentController::update');
