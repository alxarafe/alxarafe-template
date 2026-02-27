<?php
session_start();

require __DIR__ . '/../vendor/autoload.php';

use Alxarafe\Tools\Dispatcher\WebDispatcher;
use Alxarafe\Base\Config;

// Define base paths
define('BASE_PATH', __DIR__);
define('APP_PATH', realpath(__DIR__ . '/../'));
define('ALX_PATH', APP_PATH . '/vendor/alxarafe/alxarafe');

// Load Configuration
$config = Config::getConfig();

// Define URLs
$baseUrl = $config->main->url ?? ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
define('BASE_URL', rtrim($baseUrl, '/'));
define('APP_URL', BASE_URL);

// Application Branding and Theme
if ($config && isset($config->main)) {
    $config->main->appName = 'New Alxarafe Project';
    $config->main->appIcon = 'fas fa-rocket';

    // Check for theme in session first, then cookie
    $theme = $_SESSION['alx_theme_test'] ?? $_COOKIE['alx_theme'] ?? $config->main->theme ?? 'default';
    define('THEME_SKIN', $theme);
}

// Runtime Aliases and Initialization
if (class_exists(\Illuminate\Support\Str::class)) {
    class_alias(\Illuminate\Support\Str::class, 'Str');
}

// Regeneration Hook
if (isset($_GET['action']) && $_GET['action'] === 'regenerate') {
    \Alxarafe\Tools\ModuleManager::regenerate();
}

// Dispatch to App Module (Standard)
// If you rename your main module, change "App" to your module name.
WebDispatcher::dispatch('App', 'Main', 'index');
