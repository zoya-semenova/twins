<?php

namespace App\Modules\Seo\Controllers;

use App\Modules\Seo\Services\SeoTextServices;
use Laravel\Lumen\Routing\Controller as BaseController;

class SeoController extends BaseController{

    public function seoText(){
        $rez  = (new SeoTextServices())->toArray();
        return $rez;
    }


}
