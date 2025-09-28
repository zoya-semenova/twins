<?php

namespace App\Modules\Mortgage\Controllers;

use App\Modules\Mortgage\Services\FilterFieldsServices;
use App\Modules\Mortgage\Services\MortgageListServices;
use App\Modules\Mortgage\Services\MortgageTabsServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class MortgageController extends BaseController{

    public function tabs(Request $request){
        $rez = (new MortgageTabsServices($request))->toArray();
        return $rez;
    }

    public function list(Request $request){
        $rez = (new MortgageListServices($request))->toArray();
        return $rez;
    }


    public function fields(Request $request){
        $rez = (new FilterFieldsServices($request))->toArray();
        return $rez;
    }
}
