<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Services\FieldsData\CatalogFieldsData;
use App\Modules\Catalog\Services\FilterFields\CatalogFilterFields;
use App\Modules\Catalog\Services\Filters\CatalogSearch;
use stdClass;

class FlatsFilterFieldsServices extends AbstractCatalogServices{

    protected $filterFields = [ 'room','area','price', 'featureId'];

    public function getData($request){

        $request->mergeIfMissing($this->defaultParamRequest);

        $request->mergeIfMissing([
            'group'=>['flatId'],
        ]);

        $classSearch = new CatalogSearch($this->repository->getFlatGroup($request));
        $selectSearch = $classSearch->apply($request->all());

        $this->addDefaultParam($request,'viewId');
        $this->addDefaultParam($request,'complexId');
        $this->addDefaultParam($request,'statusId');


        $selectFlats = new CatalogSearch($this->repository->getFlat());
        $selectDefault = $selectFlats->apply($this->defaultParamRequest);

        $classFieldsData = new CatalogFieldsData();
        $classField = new CatalogFilterFields($this->filterFields);

        $fieldsData = $classFieldsData->apply($classField->getFilterArray(), $request, $selectDefault, $selectSearch);
        $select = $classField->apply($fieldsData);


        $seoData = $this->getSeoData($request);
        return ['field'=>$select, 'count'=>$selectSearch->count(), 'seo'=>$seoData];
    }

    protected function getSeoData($request){
        if ($request->has('room')) {
            $dbArray = $this->repository->getFilterAlias();
            $siteArray = ['room'=>$request->input('room')];
            foreach($dbArray AS $dbData){
                parse_str($dbData->filter_url, $twoArray);
                
                if(isset($seoH1)){
                  break;
                }
                foreach($siteArray AS $key=>$value){
                  if(isset($twoArray[$key]) && is_array($twoArray[$key])){
                    $test = array_uintersect($value, $twoArray[$key], 'strcasecmp');
                    if(!(count($test) == count($twoArray[$key]) && count($value) == count($twoArray[$key]))){
                      unset($metaTitle,$metaDesc);
                      break;
                    }else{
                      $seoH1 = $dbData->seo_h1;
                      $seoText = $dbData->seo_text;
                    }
                  }
                }
            }
        }
        return [
            'h1'=>$seoH1 ?? '',
            'text'=>$seoText ?? ''
        ];

    }   

      
}
