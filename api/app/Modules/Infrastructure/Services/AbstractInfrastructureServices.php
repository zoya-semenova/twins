<?php

namespace App\Modules\Infrastructure\Services;

use App\Modules\Infrastructure\Repository\InfrastructureRepository;

abstract class AbstractInfrastructureServices{

    protected $repository;

    public function __construct(InfrastructureRepository $infrastructureRepository) {
        $this->repository = $infrastructureRepository;
    }
}
