<?php

namespace App\Modules\Catalog\Services;

use App\Helper\FunctionHelper;
use App\Modules\Catalog\Services\Filters\CatalogSearch;
use App\Modules\Catalog\Services\Params\CatalogFactory;
use stdClass;

class CatalogListServices extends AbstractCatalogServices{

    public function getData($request){

        $request->mergeIfMissing($this->defaultParamRequest);

        $request->mergeIfMissing([
            'group'=>['flatId'],
        ]);

        $rezArray = [];
        $classSearch = new CatalogSearch($this->repository->getFlatGroup($request));
        $select = $classSearch->apply($request->all());
        $classFlatId = $classSearch->getIdData('flat_id');

        $emptyFlat = $this->structureBlockEmptyFlat();
        $sectionCharacteristics = $this->formatCharacteristicsData();
        $order = [];
        foreach($select AS $data){
            $flatDataManager = CatalogFactory::getDataManager('flat', $data);
            $floorDataManager = CatalogFactory::getDataManager('floor', $data);
            $sectionDataManager = CatalogFactory::getDataManager('section', $data);
            $turnDataManager = CatalogFactory::getDataManager('turn', $data);
            $complexDataManager = CatalogFactory::getDataManager('complex', $data);
            $flatId = $flatDataManager->getNumberId();
            $floorId = $floorDataManager->getNumberId();


            /**
             * Добавление пустот в порядок квартир.
             */
            if (!isset($order[$floorId])) {
                $order[$floorId] = 1;
            }
            if(isset($emptyFlat[$floorId]) && isset($emptyFlat[$floorId][$flatDataManager->getNum()])){
                $emptyDataFlat = $emptyFlat[$floorId][$flatDataManager->getNum()];
                if(!empty($emptyDataFlat['left'])){
                    $order[$floorId] += $emptyDataFlat['left'];
                }
            }
            $rezArray[$flatId]['_order'] = $order[$floorId];
            $order[$floorId]++;

            if(isset($emptyFlat[$floorId]) && isset($emptyFlat[$floorId][$flatDataManager->getNum()])){
                $emptyDataFlat = $emptyFlat[$floorId][$flatDataManager->getNum()];
                if(!empty($emptyDataFlat['right'])){
                    $order[$floorId] += $emptyDataFlat['right'];
                }
            }

            $rezArray[$flatId]['_id'] = $flatId;
            $rezArray[$flatId]['number'] = $flatDataManager->getNum();
            $rezArray[$flatId]['area'] = $flatDataManager->getArea();
            $rezArray[$flatId]['price'] = $flatDataManager->getFlatPrice();
            $rezArray[$flatId]['room'] = $flatDataManager->getBlockRoom();
            $rezArray[$flatId]['_status'] = $flatDataManager->getBlockStatus();
            $rezArray[$flatId]['_type'] = $flatDataManager->getBlockView();

            $rezArray[$flatId]['link'] = $flatDataManager->getLink();
            $rezArray[$flatId]['linkPdf'] = $flatDataManager->getPdfLink();
            $rezArray[$flatId]['angle'] = $sectionDataManager->getAngle();

            $rezArray[$flatId]['characteristics'] = !empty($sectionCharacteristics[$sectionDataManager->getNumberId()]) ? $sectionCharacteristics[$sectionDataManager->getNumberId()] : [];
            $rezArray[$flatId]['street'] = $sectionDataManager->getStreet();
            $rezArray[$flatId]['images'] = $flatDataManager->getBlockImage();

            $rezArray[$flatId]['floor'] = $floorDataManager->getBlockData();
            $rezArray[$flatId]['section'] = $sectionDataManager->getBlockData();
            $rezArray[$flatId]['turn'] = $turnDataManager->getBlockFullData();
            $rezArray[$flatId]['complex'] = $complexDataManager->getBlockData();

            $rezArray[$flatId]['visualInfo'] = $flatDataManager->getBlockVisual();
            $rezArray[$flatId] = array_merge(
                $rezArray[$flatId],
                $flatDataManager->getBlockType(),
                $flatDataManager->getOptionalProps()

            );


            if (in_array($flatId, $classFlatId)) {
                $rezArray[$flatId]['active'] = true;
            }else{
                $rezArray[$flatId]['active'] = false;
            }
        }

        $rezArray = array_values($rezArray);

        return ['list'=>FunctionHelper::arrayValues($rezArray), 'paginate'=>$this->getPaginationData($select)];
    }

    public function structureBlockEmptyFlat(){
        $select  = $this->repository->getEmptyFromFlat();
        $rezArray = [];
        foreach($select AS $item){
            $rezArray[$item->cat_floor_id][$item->flat_num]['left'] = $item->empty_flat_left;
            $rezArray[$item->cat_floor_id][$item->flat_num]['right'] = $item->empty_flat_right;
        }

        return $rezArray;
    }

    public function formatCharacteristicsData(){
        $select  = $this->repository->getFlatCharacteristics();
        $rezArray = [];
        foreach($select AS $item){
            $flatDataManager = CatalogFactory::getDataManager('flat', $item);
            $sectionDataManager = CatalogFactory::getDataManager('section', $item);
            $rezArray[$sectionDataManager->getNumberId()][$flatDataManager->getCharacteristicsId()] = $flatDataManager->getCharacteristicsFromFlat();
        }

        return $rezArray;
    }
}
