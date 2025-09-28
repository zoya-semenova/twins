<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\Sorting;

class SortPrice implements Filterable{

    use Sorting;

    protected function setField(){
        self::$field = [
            'cfa.price_action = 0',
            'cfa.price_action',
            'cfa.price'
        ];
    }
}
