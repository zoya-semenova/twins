<?php

namespace App\Modules\Index\Controllers;

use App\Modules\Index\Services\IndexImagesServices;
use App\Modules\Index\Services\IndexTopServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class IndexController extends BaseController{

    public function __construct(IndexTopServices $indexTopServices,
                                IndexImagesServices $indexImagesServices)
    {
        $this->indexTopServices = $indexTopServices;
        $this->indexImagesServices = $indexImagesServices;
    }

    public function topBlock(Request $request){
        return ['index'=>$this->indexTopServices->getData($request)];
    }

    public function imagesBlock(Request $request){
        return ['imagesBlock'=>$this->indexImagesServices->getData($request)];
    }


}
