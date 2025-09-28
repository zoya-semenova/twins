<?php

namespace App\Modules\Progress\Services;

use App\Modules\Catalog\Services\Params\CatalogFactory;
use App\Modules\Progress\Repository\ProgressRepository;
use App\Modules\Progress\Services\Filters\ProgressSearch;

abstract class AbstractProgressServices{

    public function __construct(ProgressRepository $progressRepository) {
        $this->repository = $progressRepository;
    }
}
