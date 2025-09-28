<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\DefaultParamTrait;
use App\Helper\FilterFields\ParamTraits\SelectTrait;

class Floor implements FilterField{

    use SelectTrait, DefaultParamTrait;

    protected function setData(){
        self::$param = ['title'=>'Этаж'];
        self::$defaultData = ['title'=>'Любой'];
    }
}
