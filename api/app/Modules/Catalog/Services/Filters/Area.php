<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\RangeTrait;
use Illuminate\Database\Query\Builder;

class Area implements Filterable{

    use RangeTrait;

    protected function setField(){
        self::$field = 'cfa.area';
    }
}
