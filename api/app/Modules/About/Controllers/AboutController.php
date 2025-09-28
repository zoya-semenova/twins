<?php

namespace App\Modules\About\Controllers;

use App\Modules\About\Services\AboutServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class AboutController extends BaseController{

    public function __construct(AboutServices $aboutServices)
    {
        $this->aboutServices = $aboutServices;
    }

    public function index(Request $request){
        $rez = $this->aboutServices->getData($request);
        return ['about'=>$rez];
    }
}
