<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class FloorId implements FieldsData{

    public static function apply($data)
    {
        $rez = [];
        foreach($data AS $flat){
            $floorDataBlockManager = CatalogFactory::getDataManager('floor', $flat);
            $rez[$floorDataBlockManager->getNumberId()] = $floorDataBlockManager->getBlockData();
        }
        ksort($rez);
        return $rez;
    }
}

