<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();
$routes -> setAutoRoute(true);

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
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
// Accueil
$routes->get('/', 'HomeController::index');
$routes->get('/home', 'HomeController::index');

// Equipements
$routes->get('/equipements', 'EquipementController::index');
$routes->get('/equipements/create', 'EquipementController::create');
$routes->post('/equipements/store', 'EquipementController::store');
$routes->post('/equipements/close/(:num)', 'EquipementController::close/$1');

// Pièces
$routes->get('/pieces', 'PieceController::index');
$routes->get('/pieces/create', 'PieceController::create');
$routes->post('/pieces/store', 'PieceController::store');

// Demandes
$routes->get('/demandes', 'DemandeMaintenanceController::index');
$routes->get('/demandes/create', 'DemandeMaintenanceController::create');
$routes->post('/demandes/store', 'DemandeMaintenanceController::store');
$routes->post('/demandes/close/(:num)', 'DemandeMaintenanceController::close/$1');

// Interventions
$routes->get('/interventions', 'InterventionController::index');
$routes->get('/interventions/create', 'InterventionController::create');
$routes->post('/interventions/store', 'InterventionController::store');
$routes->post('/interventions/close/(:num)', 'InterventionController::close/$1');

// Stock
$routes->get('/stock', 'StockController::index');
$routes->get('/stock/alertes', 'StockController::alertes');

// Reporting
$routes->get('/reporting', 'ReportingController::index');
$routes->get('/reporting/interventions', 'ReportingController::interventions');
$routes->get('/reporting/pieces', 'ReportingController::pieces');
$routes->get('/reporting/equipements', 'ReportingController::equipements');
$routes->get('/reporting/couts_equipements', 'ReportingController::coutsEquipements');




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
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
