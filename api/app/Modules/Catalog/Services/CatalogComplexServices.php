<?php

namespace App\Modules\Catalog\Services;

use App\Helper\FunctionHelper;
use App\Modules\Catalog\Services\Filters\CatalogSearch;
use App\Modules\Catalog\Services\Params\CatalogFactory;
use App\Modules\Catalog\Services\Params\CatalogTurnParam;

class CatalogComplexServices extends AbstractCatalogServices{

    public function getData($request){

        $request->mergeIfMissing($this->defaultParamRequest);

        $classSearch = new CatalogSearch($this->repository->getComplex());
        $select = $classSearch->apply($request->all());

        $rezArray = [];
        $complexPremiseBlock = $this->getBlockPremise($select);
        $seoData = $this->repository->seoData();
        foreach($select AS $data){
            $complexDataManager = CatalogFactory::getDataManager('complex', $data);
            $flatDataManager = CatalogFactory::getDataManager('flat', $data);
            $complexId = $complexDataManager->getNumberId();


            $rezArray[$complexId] = array_merge(
                $complexDataManager->getBlockData($seoData),
                $complexDataManager->getVisual(),
                ['premise'=>$complexPremiseBlock[$complexId]],

            );


        }
        $rezArray = FunctionHelper::arrayValues($rezArray);
        return $rezArray;
    }





    protected function getBlockPremise($select){
        $rezArray = [];
        $select = $select->unique('flat_id');
        foreach($select->all() AS $data){
            $complexDataManager = CatalogFactory::getDataManager('complex', $data);
            $flatDataManager = CatalogFactory::getDataManager('flat', $data);
            $complexId = $complexDataManager->getNumberId();

            if($flatDataManager->getNameStatus() != 'free' && $flatDataManager->getNameStatus() != 'reserved')continue;

            if(!isset($rezArray[$complexId][$flatDataManager->getViewId()]['_count'])){
                $rezArray[$complexId][$flatDataManager->getViewId()]['_count'] = 0;
            }
            if(isset($rezArray[$complexId][$flatDataManager->getViewId()]['_count'])){
                $rezArray[$complexId][$flatDataManager->getViewId()]['_type'] = (string) $flatDataManager->getViewId();
                $rezArray[$complexId][$flatDataManager->getViewId()]['_count'] += 1;
                $rezArray[$complexId][$flatDataManager->getViewId()]['link'] = $complexDataManager->getPremiseFilterLink();
                $rezArray[$complexId][$flatDataManager->getViewId()]['order'] = $complexDataManager->getViewOrder();
            }
            $rezArray[$complexId][$flatDataManager->getViewId()] = array_merge(
                $rezArray[$complexId][$flatDataManager->getViewId()],
                $complexDataManager->getViewBlock()
            );
            $rezArray[$complexId] = collect($rezArray[$complexId]);
            $rezArray[$complexId] = $rezArray[$complexId]->sortBy('order');
            $rezArray[$complexId] = $rezArray[$complexId]->all();
        }

        return $rezArray;
    }



}

