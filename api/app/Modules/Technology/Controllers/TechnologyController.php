<?php

namespace App\Modules\Technology\Controllers;

use App\Modules\Technology\Services\TechnologyImagesServices;
use App\Modules\Technology\Services\TechnologySliderServices;
use App\Modules\Technology\Services\TechnologyTextServices;
use App\Modules\Technology\Services\TechnologyTopServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class TechnologyController extends BaseController{

    public function __construct(TechnologyTopServices $technologyTopServices,
                                TechnologyTextServices $technologyTextServices,
                                TechnologySliderServices $technologySliderServices,
                                TechnologyImagesServices $technologyImagesServices)
    {
        $this->technologyTopServices = $technologyTopServices;
        $this->technologyTextServices = $technologyTextServices;
        $this->technologySliderServices = $technologySliderServices;
        $this->technologyImagesServices = $technologyImagesServices;
    }

    public function topBlock(Request $request){
        return ['topBlock'=>$this->technologyTopServices->getData($request)];
    }

    public function textBlock(Request $request){
        return ['textBlock'=>$this->technologyTextServices->getData($request)];
    }

    public function slider(Request $request){
        return ['slider'=>$this->technologySliderServices->getData($request)];
    }

    public function imagesBlock(Request $request){
        return ['imagesBlock'=>$this->technologyImagesServices->getData($request)];
    }

}
