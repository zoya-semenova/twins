<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class ViewId implements FieldsData{

    public static function apply($data)
    {
        $rez = [];
        foreach($data AS $flat){
            $flatDataBlockManager = CatalogFactory::getDataManager('flat', $flat);
            $rez[$flatDataBlockManager->getViewId()] = $flatDataBlockManager->getBlockView();
        }
        ksort($rez);
        return $rez;
    }
}

