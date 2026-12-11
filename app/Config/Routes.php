
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');

$routes->get('category', function () {
    $db = \Config\Database::connect();

    $categories = $db->table('categories')
        ->get()
        ->getResultArray();

    return view('category', [
        'categories' => $categories
    ]);
});

$routes->get('category/(:num)', 'Home::category/$1');
$routes->get('article/(:num)', 'Home::show/$1');

$routes->get('edit-article/(:num)', 'ArticleController::edit/$1');
$routes->post('update-article/(:num)', 'ArticleController::update/$1');

$routes->post('delete-article/(:num)', 'ArticleController::delete/$1');

$routes->get('search', function () {
    return view('search');
});

$routes->get('login', 'LoginController::index');
$routes->post('login', 'LoginController::authenticate');
$routes->get('logout', 'LoginController::logout');

$routes->get('admin', 'AdminController::index');

$routes->get('add-article', 'ArticleController::create');
$routes->post('save-article', 'ArticleController::save');

$routes->get('db-test', 'DatabaseTest::index');
