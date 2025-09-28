<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\RangeTrait;

class Floor implements Filterable{

    use RangeTrait;

    protected function setField(){
        self::$field = 'cf. id';
    }
}
