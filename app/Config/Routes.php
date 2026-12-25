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
$routes->set404Override(function () {
    echo view('errors/view404');
});
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::index');


// ba_smit
// routes edit tanpa input
$routes->addRedirect('/ba_smit/edit', 'ba_smit');
// routes delete tanpa input
$routes->addRedirect('/ba_smit/delete', 'ba_smit');
// routes detail
$routes->get('/ba_smit/(:segment)/(:segment)/(:segment)', 'Ba_smit::detail/$1/$2/$3');


// ba_itprgs
// routes edit tanpa input
$routes->addRedirect('/ba_itprgs/edit', 'ba_itprgs');
// routes delete tanpa input
$routes->addRedirect('/ba_itprgs/delete', 'ba_itprgs');
// routes detail
$routes->get('/ba_itprgs/(:segment)/(:segment)/(:segment)', 'Ba_itprgs::detail/$1/$2/$3');

// ba_itbusol
// routes edit tanpa input
$routes->addRedirect('/ba_itbusol/edit', 'ba_itbusol');
// routes delete tanpa input
$routes->addRedirect('/ba_itbusol/delete', 'ba_itbusol');
// routes detail
$routes->get('/ba_itbusol/(:segment)/(:segment)/(:segment)', 'Ba_itbusol::detail/$1/$2/$3');

// nr_smit
// routes edit tanpa input
$routes->addRedirect('/nr_smit/edit', 'nr_smit');
// routes delete tanpa input
$routes->addRedirect('/nr_smit/delete', 'nr_smit');
// routes detail
$routes->get('/nr_smit/(:segment)/(:segment)/(:segment)', 'Nr_smit::detail/$1/$2/$3');

// nr_itprgs
// routes edit tanpa input
$routes->addRedirect('/nr_itprgs/edit', 'nr_itprgs');
// routes delete tanpa input
$routes->addRedirect('/nr_itprgs/delete', 'nr_itprgs');
// routes detail
$routes->get('/nr_itprgs/(:segment)/(:segment)/(:segment)', 'Nr_itprgs::detail/$1/$2/$3');

// nr_itbusol
// routes edit tanpa input
$routes->addRedirect('/nr_itbusol/edit', 'nr_itbusol');
// routes delete tanpa input
$routes->addRedirect('/nr_itbusol/delete', 'nr_itbusol');
// routes detail
$routes->get('/nr_itbusol/(:segment)/(:segment)/(:segment)', 'Nr_itbusol::detail/$1/$2/$3');

// sp smit
// routes detail
$routes->get('/sp_smit/(:segment)/(:segment)/(:segment)', 'Sp_smit::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/sp_smit/edit', 'sp_smit');
// routes delete tanpa input
$routes->addRedirect('/sp_smit/delete', 'sp_smit');

// sp itprgs
// routes detail
$routes->get('/sp_itprgs/(:segment)/(:segment)/(:segment)', 'Sp_itprgs::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/sp_itprgs/edit', 'sp_itprgs');
// routes delete tanpa input
$routes->addRedirect('/sp_itprgs/delete', 'sp_itprgs');

// sp itbusol
// routes detail
$routes->get('/sp_itbusol/(:segment)/(:segment)/(:segment)', 'Sp_itbusol::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/sp_itbusol/edit', 'sp_itbusol');
// routes delete tanpa input
$routes->addRedirect('/sp_itbusol/delete', 'sp_itbusol');

// spk smit
// routes detail
$routes->get('/spk_smit/(:segment)/(:segment)/(:segment)', 'Spk_smit::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/spk_smit/edit', 'spk_smit');
// routes delete tanpa input
$routes->addRedirect('/spk_smit/delete', 'spk_smit');

// spk spk_itprgs
// routes detail
$routes->get('/spk_itprgs/(:segment)/(:segment)/(:segment)', 'Spk_itprgs::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/spk_itprgs/edit', 'spk_itprgs');
// routes delete tanpa input
$routes->addRedirect('/spk_itprgs/delete', 'spk_itprgs');

// spk spk_itbusol
// routes detail
$routes->get('/spk_itbusol/(:segment)/(:segment)/(:segment)', 'Spk_itbusol::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/spk_itbusol/edit', 'spk_itbusol');
// routes delete tanpa input
$routes->addRedirect('/spk_itbusol/delete', 'spk_itbusol');

// wo wo_smit
// routes detail
$routes->get('/wo_smit/(:segment)/(:segment)/(:segment)', 'Wo_smit::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/wo_smit/edit', 'wo_smit');
// routes delete tanpa input
$routes->addRedirect('/wo_smit/delete', 'wo_smit');

// wo wo_itprgs
// routes detail
$routes->get('/wo_itprgs/(:segment)/(:segment)/(:segment)', 'Wo_itprgs::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/wo_itprgs/edit', 'wo_itprgs');
// routes delete tanpa input
$routes->addRedirect('/wo_itprgs/delete', 'wo_itprgs');

// wo wo_itbusol
// routes detail
$routes->get('/wo_itbusol/(:segment)/(:segment)/(:segment)', 'Wo_itbusol::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/wo_itbusol/edit', 'wo_itbusol');
// routes delete tanpa input
$routes->addRedirect('/wo_itbusol/delete', 'wo_itbusol');

// pc pc_smit
// routes detail
$routes->get('/pc_smit/(:segment)/(:segment)/(:segment)', 'Pc_smit::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/pc_smit/edit', 'pc_smit');
// routes delete tanpa input
$routes->addRedirect('/pc_smit/delete', 'pc_smit');

// pc pc_itprgs
// routes detail
$routes->get('/pc_itprgs/(:segment)/(:segment)/(:segment)', 'Pc_itprgs::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/pc_itprgs/edit', 'pc_itprgs');
// routes delete tanpa input
$routes->addRedirect('/pc_itprgs/delete', 'pc_itprgs');

// pc pc_itbusol
// routes detail
$routes->get('/pc_itbusol/(:segment)/(:segment)/(:segment)', 'Pc_itbusol::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/pc_itbusol/edit', 'pc_itbusol');
// routes delete tanpa input
$routes->addRedirect('/pc_itbusol/delete', 'pc_itbusol');

// pks pks_smit
// routes detail
$routes->get('/pks_smit/(:segment)/(:segment)/(:segment)', 'Pks_smit::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/pks_smit/edit', 'pks_smit');
// routes delete tanpa input
$routes->addRedirect('/pks_smit/delete', 'pks_smit');

// pks pks_itprgs
// routes detail
$routes->get('/pks_itprgs/(:segment)/(:segment)/(:segment)', 'Pks_itprgs::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/pks_itprgs/edit', 'pks_itprgs');
// routes delete tanpa input
$routes->addRedirect('/pks_itprgs/delete', 'pks_itprgs');

// pks pks_itbusol
// routes detail
$routes->get('/pks_itbusol/(:segment)/(:segment)/(:segment)', 'Pks_itbusol::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/pks_itbusol/edit', 'pks_itbusol');
// routes delete tanpa input
$routes->addRedirect('/pks_itbusol/delete', 'pks_itbusol');

// fpsti fpsti_smit
// routes detail
$routes->get('/fpsti_smit/(:segment)/(:segment)/(:segment)', 'Fpsti_smit::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/fpsti_smit/edit', 'fpsti_smit');
// routes delete tanpa input
$routes->addRedirect('/fpsti_smit/delete', 'fpsti_smit');

// fpsti fpsti_itprgs
// routes detail
$routes->get('/fpsti_itprgs/(:segment)/(:segment)/(:segment)', 'Fpsti_itprgs::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/fpsti_itprgs/edit', 'fpsti_itprgs');
// routes delete tanpa input
$routes->addRedirect('/fpsti_itprgs/delete', 'fpsti_itprgs');

// fpsti fpsti_itbusol
// routes detail
$routes->get('/fpsti_itbusol/(:segment)/(:segment)/(:segment)', 'Fpsti_itbusol::detail/$1/$2/$3');
// routes edit tanpa input
$routes->addRedirect('/fpsti_itbusol/edit', 'fpsti_itbusol');
// routes delete tanpa input
$routes->addRedirect('/fpsti_itbusol/delete', 'fpsti_itbusol');


// logout
$routes->get('/logout', 'Auth::logout');


// edit user
$routes->get('/user/edit/(:alphanum)', 'User::edit/$1');

$routes->get('/clear/basmit', 'clear');
$routes->get('/clear/nrsmit', 'clear');
$routes->get('/clear/spsmit', 'clear');
$routes->get('/clear/smit', 'clear');
$routes->get('/clear/baitprgs', 'clear');
$routes->get('/clear/nritprgs', 'clear');
$routes->get('/clear/spitprgs', 'clear');
$routes->get('/clear/itprgs', 'clear');
$routes->get('/clear/baitbusol', 'clear');
$routes->get('/clear/nritbusol', 'clear');
$routes->get('/clear/spitbusol', 'clear');
$routes->get('/clear/itbusol', 'clear');
$routes->get('/clear/all', 'clear');

// $routes->delete('user/(:segment)', 'User::delete/$1');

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
