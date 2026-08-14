<?php

/**
 * Delivery Management System (DMS)
 * Shared Hosting / Root Directory Entry Point
 */

define('LARAVEL_START', microtime(true));

$publicPath = __DIR__ . '/public';

if (file_exists($publicPath . '/index.php')) {
    require_once $publicPath . '/index.php';
} else {
    echo "<h1>Error: Delivery Management System File Missing</h1>";
    echo "<p>Could not locate public/index.php. Please ensure all files are extracted correctly.</p>";
}
