<?php

namespace App\Modules\Banner\Controllers;

use App\Modules\Banner\Services\BannerServices;
use Laravel\Lumen\Routing\Controller as BaseController;

class BannerController extends BaseController{

    protected $bannerServices;

    public function __construct(BannerServices $bannerServices)
    {
        $this->bannerServices = $bannerServices;
    }

    public function show(){
        $rez = $this->bannerServices->getData();
        return ['banner'=>$rez];
    }
}
