<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\InZeroTrait;

class Room implements Filterable{

    use InZeroTrait;

    protected function setField(){
        self::$field = 'cfa.room';
    }
}
