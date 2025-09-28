<?php

namespace App\Modules\Mortgage\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\Sorting;

class SortConditionsOrder implements Filterable{

    use Sorting;

    protected function setField(){
        self::$field = 'c.order';
    }
}
