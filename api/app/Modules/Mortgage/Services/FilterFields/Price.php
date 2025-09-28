<?php

namespace App\Modules\Mortgage\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\OneRangeTrait;

class Price implements FilterField{

    use OneRangeTrait;

    protected function setData(){
        self::$param = ['title'=>'Стоимость квартиры,₽'];
    }
}
