<?php

namespace App\Modules\Mortgage\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\InTrait;

class TabId implements Filterable{

    use InTrait;

    protected function setField(){
        self::$field = 'cv.conditions_id';
    }
}
