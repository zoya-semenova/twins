<?php

namespace App\Modules\Banner\Services;

use App\Modules\Banner\Repository\BannerRepository;

abstract class AbstractBannerServices{

    protected $repository;

    public function __construct(BannerRepository $bannerRepository) {
        $this->repository = $bannerRepository;
    }

}
