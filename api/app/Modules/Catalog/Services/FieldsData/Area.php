<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Helper\FieldsData\ParamTraits\RangeTrait;

class Area implements FieldsData{

    use RangeTrait;

    public static function apply($data){
        list($min, $max) = RangeTrait::getData($data, 'flat_area');
        return [$min, $max];
    }
}

