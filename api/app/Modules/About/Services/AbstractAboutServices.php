<?php

namespace App\Modules\About\Services;

use App\Modules\About\Repository\AboutRepository;

abstract class AbstractAboutServices{

    public function __construct(AboutRepository $aboutRepository) {
        $this->repository = $aboutRepository;
    }

}
