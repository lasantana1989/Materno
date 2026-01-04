<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');


//Rutas del modulo Seguridad
//Seguridad - Rol-Api-Rest
$routes->get('/Seguridad/Rol', 'SeguridadRolController::index');
$routes->post('/Seguridad/Rol', 'SeguridadRolController::create');
$routes->get('/Seguridad/Rol/Eliminados', 'SeguridadRolController::eliminados');
$routes->get('/Seguridad/Rol/Show/(:num)', 'SeguridadRolController::show/$1');
$routes->get('/Seguridad/Rol/Estado/(:any)', 'SeguridadRolController::showEstado/$1');
$routes->put('/Seguridad/Rol/(:num)', 'SeguridadRolController::update/$1');
$routes->get('/Seguridad/Rol/Borrar/(:num)', 'SeguridadRolController::borrar/$1');
$routes->get('/Seguridad/Rol/Reingresar/(:num)', 'SeguridadRolController::reingresar/$1');
$routes->delete('/Seguridad/Rol/(:num)', 'SeguridadRolController::delete/$1');
$routes->get('/Seguridad/Rol/Permisos/(:num)', 'SeguridadRolController::rolPermisos/$1');
$routes->get('/Seguridad/Rol/Usuario/(:num)', 'SeguridadRolController::rolUsuarios/$1');

//Seguridad - Permiso-Rol-Api-Rest
$routes->get('/Seguridad/PermisoRol', 'SeguridadPermisoRolController::index');
$routes->post('/Seguridad/PermisoRol', 'SeguridadPermisoRolController::create');
$routes->delete('/Seguridad/PermisoRol/(:num)', 'SeguridadPermisoRolController::delete/$1');
$routes->put('/Seguridad/PermisoRol/(:num)', 'SeguridadPermisoRolController::update/$1');
$routes->get('/Seguridad/PermisoRol/Show/(:num)', 'SeguridadPermisoRolController::show/$1');

//Seguridad - Permiso-Api-Rest
$routes->get('/Seguridad/Permiso', 'SeguridadPermisoController::index');
$routes->post('/Seguridad/Permiso', 'SeguridadPermisoController::create');
$routes->get('/Seguridad/Permiso/Eliminados', 'SeguridadPermisoController::eliminados');
$routes->get('/Seguridad/Permiso/Show/(:num)', 'SeguridadPermisoController::show/$1');
$routes->get('/Seguridad/Permiso/Estado/(:any)', 'SeguridadPermisoController::showEstado/$1');
$routes->put('/Seguridad/Permiso/(:num)', 'SeguridadPermisoController::update/$1');
$routes->get('/Seguridad/Permiso/Borrar/(:num)', 'SeguridadPermisoController::borrar/$1');
$routes->get('/Seguridad/Permiso/Reingresar/(:num)', 'SeguridadPermisoController::reingresar/$1');
$routes->delete('/Seguridad/Permiso/(:num)', 'SeguridadPermisoController::delete/$1');
$routes->get('/Seguridad/Permiso/Rol/(:num)', 'SeguridadPermisoController::permisoRol/$1');

//Seguridad - Usuario-Api-Rest
$routes->get('/Seguridad/Usuario', 'SeguridadUsuarioController::index');
$routes->get('/Seguridad/Usuario/Eliminados', 'SeguridadUsuarioController::eliminados');
$routes->get('/Seguridad/Usuario/Show/(:num)', 'SeguridadUsuarioController::show/$1');
$routes->get('/Seguridad/Usuario/CI/(:any)', 'SeguridadUsuarioController::showCI/$1');
$routes->post('/Seguridad/Usuario', 'SeguridadUsuarioController::create');
$routes->put('/Seguridad/Usuario/(:num)', 'SeguridadUsuarioController::update/$1');
$routes->get('/Seguridad/Usuario/Borrar/(:num)', 'SeguridadUsuarioController::borrar/$1');
$routes->get('/Seguridad/Usuario/Reingresar/(:num)', 'SeguridadUsuarioController::reingresar/$1');
$routes->delete('/Seguridad/Usuario/(:num)', 'SeguridadUsuarioController::delete/$1');
$routes->get('/Seguridad/Usuario/Rol/(:num)', 'SeguridadUsuarioController::usuarioRol/$1');

//Seguridad - Usuario-Rol-Api-Rest
$routes->get('/Seguridad/RolUsuario', 'SeguridadRolUsuarioController::index');
$routes->post('/Seguridad/RolUsuario', 'SeguridadRolUsuarioController::create');
$routes->delete('/Seguridad/RolUsuario/(:num)', 'SeguridadRolUsuarioController::delete/$1');
$routes->put('/Seguridad/RolUsuario/(:num)', 'SeguridadRolUsuarioController::update/$1');
$routes->get('/Seguridad/RolUsuario/Show/(:num)', 'SeguridadRolUsuarioController::show/$1');

//Seguridad - Usuario-Login-Api-Rest
$routes->post('/Login', 'SeguridadUsuarioController::login');
$routes->get('/Logout', 'SeguridadUsuarioController::logout');



/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
