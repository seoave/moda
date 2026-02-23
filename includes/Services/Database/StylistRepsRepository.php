<?php

namespace WP_Moda\Services\Database;

class StylistRepsRepository extends BaseRepository
{

    protected function getTableKey(): string
    {
        return 'stylistReps';
    }

    public function getAll(): ?array {
        return $this->db->get_results("SELECT * FROM {$this->table_name}");
    }
}
