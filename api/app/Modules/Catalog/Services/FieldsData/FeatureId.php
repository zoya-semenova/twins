<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class FeatureId implements FieldsData{

    public static function apply($data)
    {
        $rez = collect();
        $active = collect();
        foreach($data AS $flat){
            if(!isset($flat->active))continue;
            $flatDataBlockManager = CatalogFactory::getDataManager('flat', $flat);
            if(!strlen($flatDataBlockManager->getFeatureId()))continue;

            if(empty($active[$flatDataBlockManager->getFeatureId()])){
                $active->prepend(['active'=>false], $flatDataBlockManager->getFeatureId());
            }
            if($active->doesntContain('false', $flatDataBlockManager->getFeatureId()) && $flat->active == true){
                $active->prepend(['active'=>true], $flatDataBlockManager->getFeatureId());
            }
            $rez->prepend($flatDataBlockManager->getBlockFeature(), $flatDataBlockManager->getFeatureId());
        }

        $rez = $rez->map(function($val, $key) use($active){
            if($active->get($key)){
                $val += $active->get($key);
            }
            return $val;
        });

        return $rez->toArray();
    }
}

