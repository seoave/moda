<?php
/**
 * Moda uninstaller
 * @link https://developer.wordpress.org/plugins/plugin-basics/uninstall-methods/
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    die;
}

// Remove database tables
global $wpdb;
$tableNames = [
    $wpdb->prefix . 'moda_stylists',
    $wpdb->prefix . 'moda_celebrities',
    $wpdb->prefix . 'moda_stylist_celebrity',
    $wpdb->prefix . 'moda_stylist_reps'
];

foreach ($tableNames as $table_name) {
    $wpdb->query("DROP TABLE IF EXISTS `$table_name`");
}
