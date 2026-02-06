<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->match(['get','post'], '/','Dashboard::index');

//Login
$routes->match(['get','post'], '/login', 'Login::index');
$routes->match(['get','post'], '/process', 'Login::process');

//logout
$routes->match(['get'],'/logout','Logout::index');


//Users
$routes->match(['get','post'], '/users', 'Users::index');
$routes->match(['get','post'], '/users/view_user/(:any)', 'Users::view_user/$1');
$routes->match(['get','post'], '/admin_users/edit_user/(:any)', 'Admin_users::edit_user/$1');
$routes->match(['get','post'], '/admin_users/reset_password/(:any)', 'Admin_users::reset_password/$1');
$routes->match(['get','post'], '/admin_users/new_user', 'Admin_users::new_user');
$routes->match(['get','post'], '/admin_users/change_password', 'Admin_users::change_password');
//$routes->match(['get','post'], '/admin_users/change_theme', 'Users::change_theme');
//roles

//Roles
$routes->match(['get','post'], '/roles', 'User_roles::index');
$routes->match(['get','post'], '/roles/view_role/(:any)', 'Roles::view_role/$1');
$routes->match(['get','post'], '/roles/edit_role/(:any)', 'Roles::edit_role/$1');
$routes->match(['get','post'], '/roles/new_role', 'Roles::new_role');