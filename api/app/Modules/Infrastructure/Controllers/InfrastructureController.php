<?php

namespace App\Modules\Infrastructure\Controllers;

use App\Modules\Infrastructure\Services\InfrastructureImagesServices;
use App\Modules\Infrastructure\Services\InfrastructureListServices;
use App\Modules\Infrastructure\Services\InfrastructureTopServices;
use App\Modules\Infrastructure\Services\InfrastructureWalkingDistanceServices;
use App\Modules\Infrastructure\Services\InfrastructureWalkingDistanceSliderServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class InfrastructureController extends BaseController{

    protected
            $infrastructureTopServices,
            $infrastructureListServices,
            $infrastructureWalkingDistanceServices,
            $infrastructureImagesServices,
            $infrastructureWalkingDistanceSlideServices;

    public function __construct(InfrastructureTopServices $infrastructureTopServices,
                                InfrastructureListServices $infrastructureListServices,
                                InfrastructureWalkingDistanceServices $infrastructureWalkingDistanceServices,
                                InfrastructureImagesServices $infrastructureImagesServices,
                                InfrastructureWalkingDistanceSliderServices $infrastructureWalkingDistanceSlideServices)
    {
        $this->infrastructureTopServices = $infrastructureTopServices;
        $this->infrastructureListServices = $infrastructureListServices;
        $this->infrastructureWalkingDistanceServices = $infrastructureWalkingDistanceServices;
        $this->infrastructureImagesServices = $infrastructureImagesServices;
        $this->infrastructureWalkingDistanceSlideServices = $infrastructureWalkingDistanceSlideServices;
    }

    public function topBlock(Request $request){
        return ['topBlock'=>$this->infrastructureTopServices->getData($request)];
    }

    public function list(Request $request){
        return ['infrastructure'=>$this->infrastructureListServices->getData($request)];
    }

    public function walkingDistance(Request $request){
        return ['walkingDistance'=>$this->infrastructureWalkingDistanceServices->getData($request)];
    }

    public function slider(Request $request){
        return ['slider'=>$this->infrastructureWalkingDistanceSlideServices->getData($request)];
    }

    public function imagesBlock(Request $request){
        return ['imagesBlock'=>$this->infrastructureImagesServices->getData($request)];
    }

}
