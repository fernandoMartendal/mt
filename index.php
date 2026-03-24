<?php

$appEnv = strtolower((string) (getenv('APP_ENV') ?: 'production'));
$isDevelopment = $appEnv === 'development';

ini_set('display_errors', $isDevelopment ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once __DIR__.'/app/core/helpers.php';

require_once __DIR__.'/app/core/Router.php';

$router = new Router();
$router->run();
