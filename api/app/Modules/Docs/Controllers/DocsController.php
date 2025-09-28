<?php

namespace App\Modules\Docs\Controllers;

use App\Modules\Docs\Services\DocsShowServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class DocsController extends BaseController{

    public function __construct(DocsShowServices $docsShowServices)
    {
        $this->docsShowServices = $docsShowServices;
    }

    public function show(){
        $rezArray = $this->docsShowServices->getData();
        return ['docs'=>$rezArray];
    }
}
