<?php

namespace App\Modules\Mortgage\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\MoreTrait;

class Credit implements Filterable{

    use MoreTrait;

    protected function setField(){
        self::$field = 'm.max_credit';
    }
}
