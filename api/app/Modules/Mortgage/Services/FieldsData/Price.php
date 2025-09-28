<?php

namespace App\Modules\Mortgage\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class Price implements FieldsData{

    public static function apply($data){
        return [$data['minPrice'], $data['maxPrice']];
    }

}
