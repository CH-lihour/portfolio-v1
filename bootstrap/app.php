<?php

use App\Core\Router;

require dirname(__DIR__) . '/vendor/autoload.php';

$router = new Router();

require dirname(__DIR__) . '/routes/web.php';

return $router;