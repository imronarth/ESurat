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
    service('response')->setStatusCode(404);
    return view('errors/view404');
});
$routes->setAutoRoute(false);

$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->get('auth', 'Auth::index');
$routes->post('login', 'Auth::loginProcess');
$routes->post('auth/loginProcess', 'Auth::loginProcess');
$routes->get('logout', 'Auth::logout');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('home', 'Home::index');
$routes->get('home/index', 'Home::index');

foreach (['user', 'kodesurat', 'jenissurat', 'baganorg'] as $section) {
    $controller = ucfirst($section);
    $routes->get($section, $controller . '::index');
    $routes->post("$section/save", $controller . '::save');
    if ($section !== 'user') {
        $routes->post("$section/edit", $controller . '::edit');
        $routes->get("$section/history", $controller . '::history');
        $routes->get("$section/ajaxDataHistory", $controller . '::ajaxDataHistory');
    }
}
$routes->get('baganorg/names', 'Baganorg::names');
$routes->get('baganorg/ajaxDataTables', 'Baganorg::ajaxDataTables');
$routes->get('user/create', 'User::create');
$routes->get('user/riwayat', 'User::riwayat');
$routes->get('user/ajaxModalRiwayat', 'User::ajaxModalRiwayat');
$routes->post('user/editpwd', 'User::editpwd');
$routes->post('user/callback', 'User::callback');
$routes->get('user/destroy/(:segment)', 'Confirm::user/$1');
$routes->post('user/destroy/(:segment)', 'User::destroy/$1');
$routes->get('profil', 'Profil::current');
$routes->get('profil/changepwd', 'Profil::changepwd');
foreach (['profil', 'user'] as $section) {
    $controller = ucfirst($section);
    $routes->get("$section/edit/(:segment)", $controller . '::edit/$1');
    $routes->post("$section/update/(:segment)", $controller . '::update/$1');
    $routes->post("$section/simpanpwd", $controller . '::simpanpwd');
}

foreach (['dokumen', 'excel', 'clear'] as $section) {
    $routes->get($section, 'Backup::page/' . $section);
}
$routes->post('dokumen/download', 'Backup::download');
$routes->post('excel/download', 'Excel::download');
$routes->post('clear/delete', 'Clear::delete');

// Keep the previous POST endpoints for one release.
foreach (array_keys(\Config\Documents::IDS) as $division) {
    $routes->post("excel/$division", "Excel::download/$division");
    $routes->post("dokumen/$division", "Backup::download/$division/all");
    $routes->post("clear/$division", "Clear::delete/$division/all");
}
$routes->post('excel/all', 'Excel::download/all');
$routes->post('dokumen/all', 'Backup::download/all/all');
$routes->post('clear/all', 'Clear::delete/all/all');

$number = '(:segment)/(:segment)/(:segment)';
foreach (config('Documents')->prefixes as $prefix => $doc) {
    $type = $doc['type'];
    $division = $doc['division'];
    $legacy = $type . $division;
    $routes->post("dokumen/$legacy", "Backup::download/$division/$type");
    $routes->post("clear/$legacy", "Clear::delete/$division/$type");

    $controller = isset(\Config\Documents::WORKFLOWS[$type]) ? 'Documents' : ucfirst($prefix);
    $routes->get("$prefix/index", $controller . '::index');
    $routes->get($prefix, $controller . '::index');
    foreach (['ajaxDataTables', 'ajaxDatatables', 'create', 'createbd', 'multiple', 'viewExcel'] as $action) {
        $routes->get("$prefix/$action", $controller . '::' . $action);
    }
    $routes->get("$prefix/template_excel", (isset(\Config\Documents::WORKFLOWS[$type]) ? 'Documents' : ucfirst($type) . '_smit') . '::template_excel');
    foreach (['save', 'savebd', 'save_multiple', 'excel'] as $action) {
        $routes->post("$prefix/$action", $controller . '::' . $action);
    }
    $routes->get("$prefix/edit/$number", $controller . '::edit/$1/$2/$3');
    $routes->post("$prefix/update/$number", $controller . '::update/$1/$2/$3');
    foreach (['delete', 'deldoc'] as $action) {
        $routes->get("$prefix/$action/$number", "Confirm::document/$prefix/$action/" . '$1/$2/$3');
        $routes->post("$prefix/$action/$number", $controller . '::' . $action . '/$1/$2/$3');
    }
    $routes->addRedirect("$prefix/edit", $prefix);
    $routes->addRedirect("$prefix/delete", $prefix);
    $routes->get("$prefix/$number", $controller . '::detail/$1/$2/$3');
}

if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
