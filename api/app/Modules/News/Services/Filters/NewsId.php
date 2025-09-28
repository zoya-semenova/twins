<?php

namespace App\Modules\News\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\OrTrait;

class NewsId implements Filterable{

    use OrTrait;

    protected function setField(){
        self::$field = ['n.id', 'n.url'];
    }

}
