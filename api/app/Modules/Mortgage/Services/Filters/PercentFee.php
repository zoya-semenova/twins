<?php

namespace App\Modules\Mortgage\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\LessTrait;

class PercentFee implements Filterable{

    use LessTrait;

    protected function setField(){
        self::$field = 'm.contribution';
    }
}
