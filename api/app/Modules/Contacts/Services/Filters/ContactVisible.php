<?php

namespace App\Modules\Contacts\Services\Filters;

use App\Helper\Filters\Filterable;
use App\Helper\Filters\ParamTraits\InTrait;

class ContactVisible implements Filterable{

    use InTrait;

    protected function setField(){
        self::$field = 'c.is_visible';
    }

}
