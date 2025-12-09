<?php
// Basic configuration for FoodFusion

// Database configuration
// Adjust environment variables as needed for your setup
$DB_DSN = getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=foodfusion;charset=utf8mb4';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application helpers
function base_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return '/' . $path;
}
