<?php

declare(strict_types=1);

ini_set('display_errors', '1');
session_start();

$basePath = dirname(__DIR__);

require_once $basePath . '/vendor/autoload.php';

use App\Core\Application;
use Dotenv\Dotenv;

// Load environment variables
Dotenv::createImmutable($basePath)->load();

// Create application instance
$app = new Application($basePath);

// Load routes
require_once $basePath . '/routes/web.php';

// Run the application
$app->run();