<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\SelectTrait;
use App\Helper\FilterFields\ParamTraits\DefaultParamTrait;

class ComplexId implements FilterField{

    use SelectTrait, DefaultParamTrait;

    protected function setData(){
        self::$param = ['title'=>'Проект'];
        self::$defaultData = ['title'=>'Все комплексы'];
    }
}
