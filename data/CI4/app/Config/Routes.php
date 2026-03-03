<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');

$routes->get('/product', to: 'ProductController::index');
$routes->get('/product/(:segment)', to: 'ProductController::index/$1');

$routes->get("/review/(:segment)", "ReviewController::createReview/$1", ['filter' => 'AuthFilter']);
$routes->post('/review/(:segment)', 'ReviewController::storeReview/$1', ['filter' => 'AuthFilter']);

$routes->get('/register', 'RegisterController::index');
$routes->post('/register', 'RegisterController::register');

$routes->get('/login', 'LoginController::index');
$routes->post('/login', 'LoginController::login');

$routes->get("/account", "AccountController::index", ['filter' => 'AuthFilter']);
$routes->get("/account/logout", "AccountController::logout", ['filter' => 'AuthFilter']);
$routes->get("/account/delete/(:segment)", "AccountController::delete/$1", ['filter' => 'AuthFilter']);
$routes->get("/account/edit", "AccountController::edit", ['filter' => 'AuthFilter']);
$routes->post("/account/update", "AccountController::update", ['filter' => 'AuthFilter']);
$routes->get("/account/editPassword", "AccountController::editPassword", ['filter' => 'AuthFilter']);
$routes->post("/account/updatePassword", "AccountController::updatePassword", ['filter' => 'AuthFilter']);

$routes->get("/favorite", "FavoriteController::index", ['filter' => 'AuthFilter']);
$routes->get("/favorite/toggle/(:segment)", "FavoriteController::toggle/$1", ['filter' => 'AuthFilter']);

$routes->get("/cart", "CartController::index", ['filter' => 'AuthFilter']);
$routes->get("/cart/delete/(:segment)", "CartController::delete/$1", ['filter' => 'AuthFilter']);
$routes->get("/cart/add/(:segment)", "CartController::add/$1", ['filter' => 'AuthFilter']);
$routes->post("/cart/update/(:segment)", "CartController::update/$1", ['filter' => 'AuthFilter']);
$routes->get("/cart/clear", "CartController::clear", ['filter' => 'AuthFilter']);

$routes->get('/admin', 'AdminController::index', ['filter' => 'AdminFilter']);
$routes->get('/admin/login', 'AdminController::getLogin');
$routes->post('/admin/login', 'AdminController::postLogin');
$routes->get('/admin/products', 'AdminController::products', ['filter' => 'AdminFilter']);
$routes->get('/admin/products/create', 'AdminController::createProduct', ['filter' => 'AdminFilter']);
$routes->post('/admin/products/store', 'AdminController::storeProduct', ['filter' => 'AdminFilter']);
$routes->get('/admin/products/edit/(:segment)', 'AdminController::editProduct/$1', ['filter' => 'AdminFilter']);
$routes->post('/admin/products/update/(:segment)', 'AdminController::updateProduct/$1', ['filter' => 'AdminFilter']);
$routes->post('/admin/products/delete/(:segment)', 'AdminController::deleteProduct/$1', ['filter' => 'AdminFilter']);
$routes->post('/admin/products/restore/(:segment)', 'AdminController::restoreProduct/$1', ['filter' => 'AdminFilter']);
$routes->post('/admin/logout', 'AdminController::logout', ['filter' => 'AdminFilter']);

$routes->get('/store', 'StoreController::index');

$routes->get("/about", "AboutController::index");
$routes->get("/infoLivraison", "InfoLivraisonController::index");
$routes->get("/retourProduit", "RetourProduitController::index");

$routes->get("/contact", "ContactController::index");

$routes->get("/checkout", "CheckoutController::index", ['filter' => 'AuthFilter']);
$routes->post("/checkout/store-information", "CheckoutController::storeInformation", ['filter' => 'AuthFilter']);
$routes->get("/checkout/store-information", "CheckoutController::index", ['filter' => 'AuthFilter']);
$routes->post("/checkout/store-payment", "CheckoutController::storePayment", ['filter' => 'AuthFilter']);
$routes->get("/checkout/confirmation", "CheckoutController::confirmation", ['filter' => 'AuthFilter']);

$routes->get("/orders", "OrderController::index", ['filter' => 'AuthFilter']);
$routes->get("/orders/(:segment)", "OrderController::suborder/$1", ['filter' => 'AuthFilter']);