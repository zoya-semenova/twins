<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\DefaultParamTrait;
use App\Helper\FilterFields\ParamTraits\SelectTrait;

class TurnId implements FilterField{

    use SelectTrait, DefaultParamTrait;

    protected function setData(){
        self::$param = ['title'=>'Секция'];
        self::$defaultData = ['title'=>'Любая'];
    }
}
