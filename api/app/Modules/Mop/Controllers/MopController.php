<?php

namespace App\Modules\Mop\Controllers;

use App\Modules\Mop\Services\MopTextServices;
use App\Modules\Mop\Services\MopTopServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class MopController extends BaseController{

    protected $mopTopServices, $mopTextServices;

    public function __construct(MopTopServices $mopTopServices,
                                MopTextServices $mopTextServices)
    {
        $this->mopTopServices = $mopTopServices;
        $this->mopTextServices = $mopTextServices;
    }

    public function topBlock(Request $request){
        return ['topBlock'=>$this->mopTopServices->getData($request)];
    }

    public function textBlock(Request $request){
        return ['textBlock'=>$this->mopTextServices->getData($request)];
    }

}
