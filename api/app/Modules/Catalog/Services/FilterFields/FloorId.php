<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\DefaultParamTrait;
use App\Helper\FilterFields\ParamTraits\SelectTrait;

class FloorId implements FilterField{

    use SelectTrait, DefaultParamTrait;

    protected function setData(){
        self::$param = ['title'=>'Уровень'];
        self::$defaultData = ['title'=>'Любой'];
    }
}
