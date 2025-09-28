<?php

namespace App\Modules\Indexing\Controllers;

use App\Modules\Indexing\Services\IndexingServices;
use App\Modules\Indexing\Services\ListPlaceServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class IndexingController extends BaseController{

    protected $listPlaceServices;

    public function __construct(ListPlaceServices $listPlaceServices)
    {
        $this->listPlaceServices = $listPlaceServices;
    }


    public function place(){
        $request = 'google';
        $rez = $this->listPlaceServices->getData($request);
        return $rez;
    }
}
