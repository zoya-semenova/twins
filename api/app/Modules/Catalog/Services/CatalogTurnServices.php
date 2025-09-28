<?php

namespace App\Modules\Catalog\Services;

use App\Helper\FunctionHelper;
use App\Modules\Catalog\Services\Filters\CatalogSearch;
use App\Modules\Catalog\Services\Params\CatalogFactory;
use App\Modules\Catalog\Services\Params\CatalogTurnParam;

class CatalogTurnServices extends AbstractCatalogServices{


    public function getData($request){

        $request->mergeIfMissing($this->defaultParamRequest);

        $rez = [];
        $premise = [];
        $status = [];
        $classSearch = new CatalogSearch($this->repository->getTurn());
        $select = $classSearch->apply($request->all());
        $flatId = $classSearch->getIdData('flat_id');
        foreach($select AS $data){
            $complexDataManager = CatalogFactory::getDataManager('complex', $data);
            $turnDataManager = CatalogFactory::getDataManager('turn', $data);
            $flatDataManager = CatalogFactory::getDataManager('flat', $data);
            $turnId = $turnDataManager->getNumberId();
            if (!isset($rez[$turnId])) {
                $rez[$turnId] = $this->collectionComplexData($turnDataManager);
                $premise[$turnId] = [];
                $status[$turnId] = $turnDataManager::STATUS_NEW;
            }

            if (in_array($flatDataManager->getNumberId(), $flatId)) {
                $rez[$turnId]['active'] = true;
            }
            $premise[$turnId] = $turnDataManager->recalculatePremise($premise[$turnId], $flatDataManager);
            $rez[$turnId]['premise'] = $turnDataManager->collectionPremise($premise[$turnId]);
        }
        $rez = FunctionHelper::arrayValues($rez);
        return $rez;
    }

    protected function collectionComplexData(CatalogTurnParam $turnDataManager) {
        return array_merge(
            $turnDataManager->getBlockFullData(),
            $turnDataManager->getVisualInfo(),
            $turnDataManager->getOptionalProps()
        );
    }

}

