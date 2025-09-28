<?php

namespace App\Modules\Catalog\Services;

use App\Helper\FunctionHelper;
use App\Modules\Catalog\Services\Filters\CatalogSearch;
use App\Modules\Catalog\Services\Params\CatalogComplexParam;
use App\Modules\Catalog\Services\Params\CatalogFactory;
use App\Modules\Catalog\Services\Params\CatalogFloorParam;
use App\Modules\Catalog\Services\Params\CatalogTurnParam;
use stdClass;

class CatalogSectionServices extends AbstractCatalogServices{

    public function getData($request){

        $request->mergeIfMissing($this->defaultParamRequest);

        $rez = [];
        $premise = [];

        $classSearch = new CatalogSearch($this->repository->getSection());
        $classSearch->apply($request->all());
        $flatId = $classSearch->getIdData('flat_id');
        $floorArrayId = $classSearch->getIdData('floor_id');

        $this->addDefaultParam($request,'turnId');
        $classSearchDefault = new CatalogSearch($this->repository->getSection());
        $selectDefault = $classSearchDefault->apply($this->defaultParamRequest);
        foreach($selectDefault AS $data){
            $turnDataManager = CatalogFactory::getDataManager('turn', $data);
            $sectionDataManager = CatalogFactory::getDataManager('section', $data);
            $floorDataManager = CatalogFactory::getDataManager('floor', $data);
            $flatDataManager = CatalogFactory::getDataManager('flat', $data);
            $sectionId = $sectionDataManager->getNumberId();
            $floorId = $floorDataManager->getNumberId();

            if (!isset($rez[$sectionId])) {
                $rez[$sectionId] = array_merge(
                    $sectionDataManager->getBlockData(),
                    ['turn'=>$turnDataManager->getBlockFullData()],
                    ['angle' => $sectionDataManager->getAngle()],
                    ['street'=>$sectionDataManager->getStreet()],

                    ['optionalProps'=>new stdClass()],

                );
            }

            if (in_array($flatDataManager->getNumberId(), $flatId)) {
                $rez[$sectionId]['active'] = true;
            }

            if (!isset($rez[$sectionId]['floor'][$floorId])) {
                $rez[$sectionId]['floor'][$floorId] = $this->collectionFloorData($floorDataManager);
                $premise[$floorId] = [];
            }
            $rez[$sectionId]['turn'] = $turnDataManager->getBlockData();
            $premise[$floorId] = $floorDataManager->recalculatePremise($premise[$floorId], $flatDataManager);

            if (in_array($floorDataManager->getNumberId(), $floorArrayId)) {
                $rez[$sectionId]['floor'][$floorId]['active'] = true;
            }
            $rez[$sectionId]['floor'][$floorId] = array_merge(
                $rez[$sectionId]['floor'][$floorId],
                ['premise' =>$floorDataManager->collectionPremise($premise[$floorId])]
            );
        }

        $rez = FunctionHelper::arrayValues($rez);
        return $rez;
    }

    protected function collectionFloorData(CatalogFloorParam $floorDataManager) {
        return array_merge(
            $floorDataManager->getBlockData(),
            $floorDataManager->getVisual(),
            $floorDataManager->getVisualInfo(),
            $floorDataManager->getOptionalProps(),
            $floorDataManager->getLink()
        );
    }
}

