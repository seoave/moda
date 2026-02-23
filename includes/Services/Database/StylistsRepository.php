<?php

namespace WP_Moda\Services\Database;

class StylistsRepository extends BaseRepository
{

    protected function getTableKey(): string
    {
        return 'stylists';
    }

    public function getAll(): array {
        return $this->db->get_results("SELECT * FROM {$this->table_name}");
    }
}
