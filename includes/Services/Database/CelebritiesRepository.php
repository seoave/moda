<?php

namespace WP_Moda\Services\Database;

class CelebritiesRepository extends BaseRepository
{

    protected function getTableKey(): string
    {
        return 'celebrities';
    }

    public function getAll(): array {
        return $this->db->get_results("SELECT * FROM {$this->table_name}");
    }
}
