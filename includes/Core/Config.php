<?php

namespace WP_Moda\Core;

class Config {
    public const REST_NAMESPACE = 'my-custom-api/v1';

    private array $settings;

    public function __construct(array $settings) {
        $this->settings = $settings;
    }

    /**
     * Get settings value by key
     */
    public function get(string $key, $default = null) {
        return $this->settings[$key] ?? $default;
    }

    /**
     * Tables
     */
    public function getTable(string $key): string {
        return $this->settings['tables'][$key] ?? '';
    }
}
