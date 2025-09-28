<?php

namespace App\Modules\News\Controllers;

use App\Modules\News\Services\NewsListServices;
use App\Modules\News\Services\NewsShowServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class NewsController extends BaseController{

    public function __construct(NewsListServices $newsListServices,
                                NewsShowServices $newsShowServices)
    {
        $this->newsListServices = $newsListServices;
        $this->newsShowServices = $newsShowServices;
    }

    public function list(Request $request){
        $rezArray = $this->newsListServices->getData($request);
        return $rezArray;
    }

    public function show(Request $request){
        $rezArray = $this->newsShowServices->getData($request);
        return $rezArray;
    }
}
