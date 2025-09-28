<?php

namespace App\Modules\Improvement\Services;

use App\Modules\Improvement\Repository\ImprovementRepository;

abstract class AbstractImprovementServices{

    public function __construct(ImprovementRepository $improvementRepository) {
        $this->repository = $improvementRepository;
    }
}
