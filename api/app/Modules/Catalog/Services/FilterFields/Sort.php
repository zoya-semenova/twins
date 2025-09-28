<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\SortTrait;

class Sort implements FilterField{

    use SortTrait;

    protected function setData(){
        self::$param = [];
    }
}
