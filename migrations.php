<?php

declare(strict_types=1);

ini_set('display_errors', '1');

$basePath = __DIR__;

require_once $basePath . '/vendor/autoload.php';

use App\Core\Application;
use Dotenv\Dotenv;

// Load environment variables
Dotenv::createImmutable($basePath)->load();

// Create application instance
$app = new Application($basePath);

//
$app->database->applyMigrations();