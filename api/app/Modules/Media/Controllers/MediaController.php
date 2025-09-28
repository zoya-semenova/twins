<?php

namespace App\Modules\Media\Controllers;

use App\Modules\Media\Services\MediaListServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class MediaController extends BaseController{

    protected $mediaListServices;

    public function __construct(MediaListServices $mediaListServices)
    {
        $this->mediaListServices = $mediaListServices;
    }

    public function list(Request $request){
        $rezArray = $this->mediaListServices->getData($request);
        return $rezArray;
    }
}
