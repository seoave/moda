<?php

namespace WP_Moda\Core;

class Bootstrap
{
    public static function createContainer(): Container
    {
        $container = new Container();

        $container->set(Config::class, function () {
            global $wpdb;

            $rootPath = dirname(__DIR__, 2);
            $pluginFile = $rootPath . '/moda.php';
            $tablePrefix = 'moda_';

            return new Config([
                'pluginPath' => plugin_dir_path($pluginFile),
                'pluginUrl' => plugin_dir_url($pluginFile),
                'tables' => [
                    'stylists' => $wpdb->prefix . $tablePrefix . 'stylists',
                    'celebrities' => $wpdb->prefix . $tablePrefix . 'celebrities',
                    'stylistCelebrity' => $wpdb->prefix . $tablePrefix . 'stylist_celebrity',
                    'stylistReps' => $wpdb->prefix . $tablePrefix . 'stylist_reps'
                ],
                'dbVersion' => '1.0.0'
            ]);
        });

        return $container;
    }
}
