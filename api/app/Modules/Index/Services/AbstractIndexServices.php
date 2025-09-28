<?php

namespace App\Modules\Index\Services;

use App\Modules\Index\Repository\IndexRepository;

abstract class AbstractIndexServices{

    protected $repository;

    public function __construct(IndexRepository $indexRepository) {
        $this->repository = $indexRepository;
    }
}
