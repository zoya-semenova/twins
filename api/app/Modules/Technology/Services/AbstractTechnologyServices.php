<?php

namespace App\Modules\Technology\Services;

use App\Modules\Technology\Repository\TechnologyRepository;

abstract class AbstractTechnologyServices{

    public function __construct(TechnologyRepository $technologyRepository) {
        $this->repository = $technologyRepository;
    }
}
