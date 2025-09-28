<?php

namespace App\Modules\Mop\Services;

use App\Modules\Mop\Repository\MopRepository;

abstract class AbstractMopServices{

    protected $repository;

    public function __construct(MopRepository $mopRepository) {
        $this->repository = $mopRepository;
    }
}
