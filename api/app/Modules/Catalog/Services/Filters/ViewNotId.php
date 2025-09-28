<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\NotInTrait;
use Illuminate\Database\Query\Builder;

class ViewNotId implements Filterable{

    use NotInTrait;

    protected function setField(){
        self::$field = 'cv.id';
    }
}
