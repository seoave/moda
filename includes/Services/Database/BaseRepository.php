<?php

namespace WP_Moda\Services\Database;

use WP_Moda\Core\Config;

abstract class BaseRepository {
    protected \wpdb $db;
    protected string $tableName;

    public function __construct(Config $config) {
        global $wpdb;
        $this->db = $wpdb;
        $this->tableName = $config->getTable($this->getTableKey());
    }

    abstract protected function getTableKey(): string;

    public function find(int $id): ?object {
        return $this->db->get_row(
            $this->db->prepare("SELECT * FROM {$this->tableName} WHERE id = %d", $id)
        );
    }
}
