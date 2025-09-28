<?php

namespace App\Modules\Indexing\Services;

use App\Modules\Indexing\Repository\IndexingRepository;

abstract class AbstractIndexingServices{

    protected $repository;

    public function __construct() {
        $this->repository = new IndexingRepository;
    }

}
