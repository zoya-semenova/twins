<?php

namespace App\Modules\News\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\NotInTrait;

class NewsNotId implements Filterable{

    use NotInTrait;

    protected function setField(){
        self::$field = 'n.id';
    }

}
