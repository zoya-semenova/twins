<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\Sorting;

class SortFlatOrder implements Filterable{

    use Sorting;

    protected function setField(){
        self::$field = 'cfa.order';
    }
}
