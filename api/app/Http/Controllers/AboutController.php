<?php

namespace App\Http\Controllers;

use App\Repository\About\AboutRepository;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class AboutController extends BaseController{

    public function __construct(AboutRepository $aboutRepository)
    {
        $this->aboutRepository = $aboutRepository;
    }

    public function slider(){
        return 'Slider';
    }

    public function feature(Request $request){
        if(!$this->aboutRepository->checkFeature($request->route('feature')))abort('404');
        return 'Feature';
    }
}
