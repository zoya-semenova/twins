<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\Grouping;

class Group implements Filterable{

    use Grouping;

    protected function setField(){
        self::$field = [
            'flatId'=>'cfa.id',
            'typeId'=>'cty.id'
        ];
    }
}
