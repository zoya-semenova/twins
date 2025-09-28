<?php

namespace App\Modules\Progress\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\InTrait;

class AlbumId implements Filterable{

    use InTrait;

    protected function setField(){
        self::$field = 'p.id';
    }

}
