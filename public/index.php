<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

use Library\Database;
use Library\Router;
use Library\Request;
use Library\Session;
use Library\View;

// Load environment
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

// Config
$appConfig = require dirname(__DIR__) . '/config/app.php';
$dbConfig = require dirname(__DIR__) . '/config/database.php';

// Core
$db = Database::connect($dbConfig);
$session = new Session();
$request = new Request();
$view = new View($session);
$router = new Router();

// Services
$userRepository = new \Library\Repository\UserRepository($db);
$bookRepository = new \Library\Repository\BookRepository($db);
$categoryRepository = new \Library\Repository\CategoryRepository($db);
$fileUploader = new \Library\Services\FileUploadService(
    $appConfig['upload_max_size'],
    $appConfig['allowed_extensions'],
);
$authService = new \Library\Services\AuthService($userRepository, $session);
$bookValidator = new \Library\Validators\BookValidator();
$categoryValidator = new \Library\Validators\CategoryValidator();

// Middleware
$authMiddleware = new \Library\Middleware\AuthMiddleware();

// Controllers
$homeController = new \Library\Controllers\HomeController($categoryRepository, $view);
$authController = new \Library\Controllers\AuthController($authService, $view);
$bookController = new \Library\Controllers\BookController(
    $bookRepository, $categoryRepository, $fileUploader, $bookValidator, $view,
);
$categoryController = new \Library\Controllers\CategoryController(
    $categoryRepository, $fileUploader, $categoryValidator, $view,
);

// Routes
$router->get('/', $homeController);

// Auth
$router->get('/login', $authController->loginForm(...));
$router->post('/login', $authController->login(...));
$router->get('/register', $authController->registerForm(...));
$router->post('/register', $authController->register(...));
$router->get('/logout', $authController->logout(...));

// Books
$router->get('/books', $bookController->index(...));
$router->get('/books/create', $bookController->createForm(...), [$authMiddleware]);
$router->post('/books/create', $bookController->store(...), [$authMiddleware]);
$router->post('/books/{id}/delete', $bookController->destroy(...), [$authMiddleware]);

// Categories
$router->get('/categories', $categoryController->index(...));
$router->get('/categories/create', $categoryController->createForm(...), [$authMiddleware]);
$router->post('/categories/create', $categoryController->store(...), [$authMiddleware]);
$router->post('/categories/{id}/delete', $categoryController->destroy(...), [$authMiddleware]);

// Dispatch
$response = $router->dispatch($request, $session);
$response->send();
