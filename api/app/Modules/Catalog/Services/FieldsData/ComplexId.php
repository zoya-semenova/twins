<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class ComplexId implements FieldsData{

    public static function apply($data)
    {
        $rez = [];
        foreach($data AS $flat){
            $complexDataBlockManager = CatalogFactory::getDataManager('complex', $flat);
            $rez[$complexDataBlockManager->getNumberId()] = $complexDataBlockManager->getBlockData();
        }
        return $rez;
    }
}

