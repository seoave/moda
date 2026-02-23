<?php

namespace WP_Moda\Services\Rest;

use WP_Moda\Interfaces\BootableInterface;
use WP_REST_Request;
use WP_REST_Response;

abstract class BaseRestService implements BootableInterface
{
    protected string $namespace = 'moda/v1';
    protected string $resourceName;

    public function boot(): void
    {
        add_action('rest_api_init', [$this, 'registerRoutes']);
    }

    /**
     * Each child class must implement route registration.
     */
    abstract public function registerRoutes(): void;

    /**
     * Default permission check.
     */
    public function checkPermission(WP_REST_Request $request): bool
    {
        return current_user_can('manage_options');
    }

    /**
     * Standard success response wrapper.
     */
    protected function success(array $data = [], int $status = 200): WP_REST_Response
    {
        return new WP_REST_Response(array_merge(['success' => true], $data), $status);
    }
}
