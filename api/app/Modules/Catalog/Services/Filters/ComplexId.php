<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\InTrait;
use Illuminate\Database\Query\Builder;

class ComplexId implements Filterable{

    use InTrait;

    protected function setField(){
        self::$field = 'cc.id';
    }

}
