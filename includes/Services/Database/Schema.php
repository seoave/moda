<?php

namespace WP_Moda\Services\Database;

use WP_Moda\Core\Config;

readonly class Schema
{
    public function __construct(private Config $config) { }

    /**
     * Creates or updates all tables.
     */
    public function createTables(): void
    {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $tables = [
            $this->config->getTable('stylists') => "
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                full_name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NULL,
                phone VARCHAR(20) NULL,
                instagram VARCHAR(100) NULL,
                website VARCHAR(100) NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
                PRIMARY KEY  (id)
            ",
            $this->config->getTable('celebrities') => "
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                full_name VARCHAR(100) NOT NULL,
                industry VARCHAR(50) NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
                PRIMARY KEY  (id)
            ",
            $this->config->getTable('stylistReps') => "
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                stylist_id INT NOT NULL,
                rep_name VARCHAR(100) NOT NULL,
                company VARCHAR(100) NULL,
                rep_email VARCHAR(100) NULL,
                rep_phone VARCHAR(20) NULL,
                territory VARCHAR(100) NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
                PRIMARY KEY  (id)
            ",
            $this->config->getTable('stylistCelebrity') => "
                stylist_id INT NOT NULL,
                celebrity_id INT NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                notes VARCHAR(300) NULL,
                UNIQUE KEY unique_pairing (stylist_id, celebrity_id),
                KEY stylist_id (stylist_id),
                KEY celebrity_id (celebrity_id)
            ",
        ];

        foreach ($tables as $tableName => $columns) {
            $sql = "CREATE TABLE $tableName (
                $columns
            ) $charset_collate;";

            dbDelta($sql);
        }
    }
}
