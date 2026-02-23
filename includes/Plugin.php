<?php

namespace WP_Moda;

use WP_Moda\Core\Config;
use WP_Moda\Core\Container;
use WP_Moda\Interfaces\BootableInterface;
use WP_Moda\Services\Database\CelebritiesRepository;
use WP_Moda\Services\Database\Schema;
use WP_Moda\Services\Database\StylistRepsRepository;
use WP_Moda\Services\Database\StylistsCelebrityRepository;
use WP_Moda\Services\Database\StylistsRepository;

/**
 * Main Plugin Class
 * Responsible for bootstrapping the application.
 */
final class Plugin {

    private Container $container;
    private static ?Plugin $instance = null;

    /**
     * Services that run on every request.
     */
    private array $coreServices = [
        Config::class,
        Schema::class,
    ];

    /**
     * Services for Admin Dashboard only.
     */
    private array $adminServices = [
        Admin\AdminMenu::class,
        StylistsRepository::class,
        StylistRepsRepository::class,
        StylistsCelebrityRepository::class,
        CelebritiesRepository::class,
    ];

    /**
     * Services for REST API requests.
     */
    private array $apiServices = [
       // Api\CustomDataController::class,
    ];

    private function __construct(Container $container) {
        $this->container = $container;
    }

    public static function getInstance(?Container $container = null): self {
        if (null === self::$instance && $container !== null) {
            self::$instance = new self($container);
        }
        return self::$instance;
    }

    /**
     * Entry point for the plugin logic.
     * @throws \Exception
     */
    public function run(): void {
        add_action('init', fn() => $this->bootServices($this->coreServices));

        if (is_admin()) {
            add_action('init', fn() => $this->bootServices($this->adminServices));
        }

        add_action('rest_api_init', fn() => $this->bootServices($this->apiServices));
    }

    /**
     * Instantiates and boots services via Container.
     * * @param array<class-string> $services
     * @throws \Exception
     */
    private function bootServices(array $services): void {
        foreach ($services as $class) {
            $instance = $this->container->get($class);
            if ($instance instanceof BootableInterface) {
                $instance->boot();
            }
        }
    }

    public function getContainer(): Container {
        return $this->container;
    }
}
