<?php

namespace App\Modules\Advantages\Controllers;

use App\Modules\Advantages\Services\AdvantagesListServices;
use Laravel\Lumen\Routing\Controller as BaseController;

class AdvantagesController extends BaseController{

    public function list(){
        $rez  = (new AdvantagesListServices())->toArray();
        return $rez;
    }


}
