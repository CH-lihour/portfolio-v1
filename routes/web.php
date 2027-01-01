<?php

use App\Controllers\HomeController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/about', [HomeController::class, 'about']);

$router->get('/projects', [HomeController::class, 'projects']);

$router->get('/contacts', [HomeController::class, 'contacts']);