<?php

namespace App\Modules\Mortgage\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\Grouping;

class Group implements Filterable{

    use Grouping;

    protected function setField(){
        self::$field = [
            'conditionsId'=>'c.id',
            'typeId'=>'cty.id'
        ];
    }
}
