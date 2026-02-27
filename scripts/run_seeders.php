<?php

require __DIR__ . '/../vendor/autoload.php';

use Alxarafe\Base\Config;

// Define base paths
define('BASE_PATH', realpath(__DIR__ . '/../public'));
define('APP_PATH', realpath(__DIR__ . '/../'));

echo "Running seeders...\n";

if (Config::runSeeders()) {
    echo "Seeders completed successfully.\n";
} else {
    echo "Error during seeding.\n";
    exit(1);
}
