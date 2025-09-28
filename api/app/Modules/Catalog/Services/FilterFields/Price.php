<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\RangeTrait;

class Price implements FilterField{

    use RangeTrait;

    protected function setData(){
        self::$param = ['title'=>'Цена'];
    }
}
