<?php

namespace App\Modules\Catalog\Controllers;

use App\Modules\Catalog\Services\CatalogComplexServices;
use App\Modules\Catalog\Services\CatalogListServices;
use App\Modules\Catalog\Services\CatalogSectionServices;
use App\Modules\Catalog\Services\CatalogStatusServices;
use App\Modules\Catalog\Services\CatalogTurnServices;
use App\Modules\Catalog\Services\CatalogViewServices;
use App\Modules\Catalog\Services\FlatsFilterFieldsServices;
use App\Modules\Catalog\Services\SortFilterFieldsServices;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class CatalogController extends BaseController{

    public function __construct(CatalogListServices $catalogListServices,
                                CatalogStatusServices $catalogStatusServices,
                                CatalogViewServices $catalogViewServices,
                                FlatsFilterFieldsServices $flatsFilterFieldsServices,
                                CatalogTurnServices $catalogTurnServices,
                                CatalogComplexServices $catalogComplexServices,
                                CatalogSectionServices $catalogSectionServices,
                                SortFilterFieldsServices $sortFilterFieldsServices)
    {
        $this->catalogComplexServices = $catalogComplexServices;
        $this->catalogTurnServices = $catalogTurnServices;
        $this->catalogSectionServices = $catalogSectionServices;

        $this->catalogListServices = $catalogListServices;

        $this->catalogStatusServices = $catalogStatusServices;
        $this->catalogViewServices = $catalogViewServices;

        $this->flatsFilterFieldsServices = $flatsFilterFieldsServices;
        $this->sortFilterFieldsServices = $sortFilterFieldsServices;
    }

    public function complexList(Request $request){
        $rez = $this->catalogComplexServices->getData($request);
        return ['complex'=>$rez];
    }

    public function turnList(Request $request){
        $rez = $this->catalogTurnServices->getData($request);
        return ['turn'=>$rez];
    }

    public function sectionList(Request $request){
        $rez = $this->catalogSectionServices->getData($request);
        return ['section'=>$rez];
    }

    public function viewList(){
        $rez = $this->catalogViewServices->getData();
        return $rez;
    }

    public function statusList(){
        return $this->catalogStatusServices->getData();
    }


    public function flatList(Request $request){
        $rez = $this->catalogListServices->getData($request);
        return $rez;
    }

    public function flatsField(Request $request){
        $rez = $this->flatsFilterFieldsServices->getData($request);
        return $rez;
    }


    public function sortField(Request $request){
        $rez = $this->sortFilterFieldsServices->getData($request);
        return $rez;
    }
}
