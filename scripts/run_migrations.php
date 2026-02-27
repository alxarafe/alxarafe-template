<?php

require __DIR__ . '/../vendor/autoload.php';

use Alxarafe\Base\Config;

// Define base paths
define('BASE_PATH', realpath(__DIR__ . '/../public'));
define('APP_PATH', realpath(__DIR__ . '/../'));

echo "Starting migrations...\n";

if (Config::doRunMigrations()) {
    echo "Migrations completed successfully.\n";
} else {
    echo "Error during migrations.\n";
    exit(1);
}
