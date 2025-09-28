<?php

namespace App\Modules\Finishing\Controllers;

use App\Modules\Finishing\Services\FinishingDefaultServices;
use App\Modules\Finishing\Services\FinishingImagesServices;
use App\Modules\Finishing\Services\FinishingTopServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class FinishingController extends BaseController{

    public function __construct(FinishingTopServices $finishingTopServices,
                                FinishingDefaultServices $finishingDefaultServices,
                                FinishingImagesServices $finishingImagesServices)
    {
        $this->finishingTopServices = $finishingTopServices;
        $this->finishingDefaultServices = $finishingDefaultServices;
        $this->finishingImagesServices = $finishingImagesServices;
    }

    public function topBlock(Request $request){
        return ['topBlock'=>$this->finishingTopServices->getData($request)];
    }

    public function default(Request $request){
        return ['default'=>$this->finishingDefaultServices->getData($request)];
    }

    public function imagesBlock(Request $request){
        return ['imagesBlock'=>$this->finishingImagesServices->getData($request)];
    }

}
