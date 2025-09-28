<?php

namespace App\Modules\Progress\Controllers;

use App\Modules\Progress\Services\ProgressListServices;
use App\Modules\Progress\Services\ProgressShowServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class ProgressController extends BaseController{

    public function __construct(ProgressShowServices $progressShowServices,
                                ProgressListServices $progressListServices)
    {
        $this->progressShowServices = $progressShowServices;
        $this->progressListServices = $progressListServices;
    }

    public function list(Request $request){
        return ['list'=>$this->progressListServices->getData($request)];
    }


    public function show(Request $request){
        return ['album'=>$this->progressShowServices->getData($request)];
    }
}
