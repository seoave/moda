<?php

namespace WP_Moda\Services\Database;

class StylistsCelebrityRepository extends BaseRepository
{

    protected function getTableKey(): string
    {
        return 'stylists';
    }
}
