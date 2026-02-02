<?php
// Start Session
session_start();

// Debug mode
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Load Composer Autoload
require_once __DIR__ . '/../vendor/autoload.php';

// Load .env
use Core\DotEnv;

(new DotEnv(__DIR__ . '/../.env'))->load();

use Bramus\Router\Router;

try {
    // Init Router
    $router = new Router();

    // Define Routes
    // -- Auth Routes --
    $router->get('/login', 'App\Controllers\AuthController@login');
    $router->post('/login', 'App\Controllers\AuthController@processLogin');
    $router->get('/register', 'App\Controllers\AuthController@register');
    $router->post('/register', 'App\Controllers\AuthController@processRegister');
    $router->get('/logout', 'App\Controllers\AuthController@logout');

    // -- Admin Routes --
    $router->mount('/admin', function () use ($router) {
        $router->get('/', 'App\Controllers\Admin\DashboardController@index');
        $router->get('/categories', 'App\Controllers\Admin\CategoryController@index');
        $router->get('/categories/create', 'App\Controllers\Admin\CategoryController@create');
        $router->post('/categories/store', 'App\Controllers\Admin\CategoryController@store');
        $router->get('/categories/edit/{id}', 'App\Controllers\Admin\CategoryController@edit');
        $router->post('/categories/update/{id}', 'App\Controllers\Admin\CategoryController@update');
        $router->get('/categories/delete/{id}', 'App\Controllers\Admin\CategoryController@delete');

        // Brand CRUD
        $router->get('/brands', 'App\Controllers\Admin\BrandController@index');
        $router->get('/brands/create', 'App\Controllers\Admin\BrandController@create');
        $router->post('/brands/store', 'App\Controllers\Admin\BrandController@store');
        $router->get('/brands/edit/{id}', 'App\Controllers\Admin\BrandController@edit');
        $router->post('/brands/update/{id}', 'App\Controllers\Admin\BrandController@update');
        $router->get('/brands/delete/{id}', 'App\Controllers\Admin\BrandController@delete');

        // Product CRUD
        $router->get('/products', 'App\Controllers\Admin\ProductController@index');
        $router->get('/products/create', 'App\Controllers\Admin\ProductController@create');
        $router->post('/products/store', 'App\Controllers\Admin\ProductController@store');
        $router->get('/products/edit/{id}', 'App\Controllers\Admin\ProductController@edit');
        $router->post('/products/update/{id}', 'App\Controllers\Admin\ProductController@update');
        $router->get('/products/delete/{id}', 'App\Controllers\Admin\ProductController@delete');
        $router->get('/products/gallery/delete/{id}', 'App\Controllers\Admin\ProductController@deleteGallery');

        // User Management
        $router->get('/users', 'App\Controllers\Admin\UserController@index');
        $router->get('/users/toggle/{id}', 'App\Controllers\Admin\UserController@toggleStatus');
        $router->get('/users/edit/{id}', 'App\Controllers\Admin\UserController@edit');
        $router->post('/users/update/{id}', 'App\Controllers\Admin\UserController@update');
        $router->get('/users/delete/{id}', 'App\Controllers\Admin\UserController@delete');
    });

    // -- Home Routes --
    $router->get('/', 'App\Controllers\HomeController@index');
    $router->get('/shop', 'App\Controllers\ShopController@index');
    $router->get('/product/{slug}', 'App\Controllers\ProductDetailController@show');

    // -- Cart Routes --
    $router->get('/cart', 'App\Controllers\CartController@index');
    $router->post('/cart/add', 'App\Controllers\CartController@add');
    $router->post('/cart/update', 'App\Controllers\CartController@update');
    $router->get('/cart/remove/{id}', 'App\Controllers\CartController@remove');

    // Custom 404 Handler
    $router->set404(function () {
        header('HTTP/1.1 404 Not Found');
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>The requested URL was not found on this server.</p>";
    });

    // Run Router
    $router->run();
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;color:#721c24;padding:20px;border:1px solid #f5c6cb;'>";
    echo "<h3>Critical Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</div>";
}
