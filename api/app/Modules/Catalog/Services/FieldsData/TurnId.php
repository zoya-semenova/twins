<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class TurnId implements FieldsData{

    public static function apply($data)
    {
        $rez = [];
        foreach($data AS $flat){
            $turnDataBlockManager = CatalogFactory::getDataManager('turn', $flat);
            if(!strlen($turnDataBlockManager->getNumberId()))continue;
            $rez[$turnDataBlockManager->getNumberId()] = $turnDataBlockManager->getBlockData();
        }
        ksort($rez);
        return $rez;
    }
}

