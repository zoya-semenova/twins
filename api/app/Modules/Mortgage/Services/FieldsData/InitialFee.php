<?php

namespace App\Modules\Mortgage\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class InitialFee implements FieldsData{

    public static function apply($data){
        return [$data['initialFeeMin'], $data['initialFeeMax']];
    }

}
