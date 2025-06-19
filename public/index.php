<?php

declare(strict_types=1);

ini_set('display_errors', '1');
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Application;
use Dotenv\Dotenv;

$basePath = dirname(__DIR__);

// Load environment variables
Dotenv::createImmutable($basePath)->load();

// Create application instance
$app = new Application($basePath);

// Load routes
require_once $basePath . '/routes/web.php';

// Run the application
$app->run();