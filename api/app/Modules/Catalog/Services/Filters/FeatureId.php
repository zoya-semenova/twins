<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\InTrait;

class FeatureId implements Filterable{

    use InTrait;

    protected function setField(){
        self::$field = 'ff.id';
    }
}
