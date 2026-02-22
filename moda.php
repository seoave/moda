<?php
/**
 * Plugin Name: Moda
 * Plugin URI: https://moda.moda/
 * Author: Oleksandr Burkhan
 * Author URI: https://moda.moda/
 * Description: Celebrity stylists database
 * Version: 1.0
 * License: Commercial
 * Text Domain: moda
 * © All Rights BBE Marketing
 */

if (!defined('ABSPATH')) {
    exit;
}

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

$container = \WP_Moda\Core\Bootstrap::createContainer();
$plugin = \WP_Moda\Plugin::getInstance($container);

try {
    $plugin->run();
} catch (Exception $e) {
    error_log($e->getMessage());
}

register_activation_hook(__FILE__, function () use ($container) {
    $schema = $container->get(\WP_Moda\Services\Database\Schema::class);
    $schema->createTables();
});
