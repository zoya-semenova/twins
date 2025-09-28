<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class Price implements FieldsData{

    public static function apply($data){
        $min = null;
        $max = null;
        foreach($data AS $flat){
            $flatDataBlockManager = CatalogFactory::getDataManager('flat', $flat);
            if (!empty($flatDataBlockManager->getPrice())) {
                $rangeData = self::addRange($min, $max, $flatDataBlockManager->getPrice());
                $max = $rangeData['max'];
                $min = $rangeData['min'];
            }
        }
        return [$min, $max];
    }

    private static function addRange($methodMin, $methodMax, $data) {
        if (!isset($methodMin) && !isset($methodMax)) {
            $methodMin = $data;
            $methodMax = $data;
        }

        if (!empty($methodMin) && $methodMin > $data) {
            $methodMin =$data;
        } elseif (!empty($methodMax) && $methodMax < $data) {
            $methodMax = $data;
        }
        return ['min'=>$methodMin, 'max'=>$methodMax];
    }
}
