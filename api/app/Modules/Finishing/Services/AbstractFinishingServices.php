<?php

namespace App\Modules\Finishing\Services;

use App\Modules\Finishing\Repository\FinishingRepository;

abstract class AbstractFinishingServices{

    public function __construct(FinishingRepository $finishingRepository) {
        $this->repository = $finishingRepository;
    }
}
