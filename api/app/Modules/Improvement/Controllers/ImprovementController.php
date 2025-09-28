<?php

namespace App\Modules\Improvement\Controllers;

use App\Modules\Improvement\Services\ImprovementImagesServices;
use App\Modules\Improvement\Services\ImprovementPlanServices;
use App\Modules\Improvement\Services\ImprovementSliderServices;
use App\Modules\Improvement\Services\ImprovementTopServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class ImprovementController extends BaseController{

    public function __construct(ImprovementTopServices $improvementTopServices,
                                ImprovementPlanServices $improvementPlanServices,
                                ImprovementSliderServices $improvementSliderServices,
                                ImprovementImagesServices $improvementImagesServices

    )
    {
        $this->improvementTopServices = $improvementTopServices;
        $this->improvementPlanServices = $improvementPlanServices;
        $this->improvementSliderServices = $improvementSliderServices;
        $this->improvementImagesServices = $improvementImagesServices;
    }

    public function topBlock(Request $request){
        return ['topBlock'=>$this->improvementTopServices->getData($request)];
    }

    public function plan(Request $request){
        return ['plan'=>$this->improvementPlanServices->getData($request)];
    }

    public function slider(Request $request){
        return ['slider'=>$this->improvementSliderServices->getData($request)];
    }

    public function imagesBlock(Request $request){
        return ['imagesBlock'=>$this->improvementImagesServices->getData($request)];
    }

}
