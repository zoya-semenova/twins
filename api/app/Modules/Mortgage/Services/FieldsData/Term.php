<?php

namespace App\Modules\Mortgage\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Helper\FieldsData\ParamTraits\RangeTrait;

class Term implements FieldsData{

    use RangeTrait;

    public static function apply($data){
        return [$data['minTerm'], $data['maxTerm']];
    }
}

