<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class Room implements FieldsData{

    public static function apply($data)
    {
        $rez = [];
        foreach($data AS $flat){
            $flatDataBlockManager = CatalogFactory::getDataManager('flat', $flat);
            if(!strlen($flatDataBlockManager->getRoom()))continue;
            $rez[$flatDataBlockManager->getRoom()] = [
                '_id' => $flatDataBlockManager->getRoom(),
                'title' => $flatDataBlockManager->getRoom()
            ];
        }
        ksort($rez);
        return $rez;
    }
}
