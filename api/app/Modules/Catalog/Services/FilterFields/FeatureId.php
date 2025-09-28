<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\CheckboxTrait;
use App\Helper\FilterFields\ParamTraits\DefaultParamTrait;

class FeatureId implements FilterField{

    use CheckboxTrait, DefaultParamTrait;

    protected function setData(){
        self::$param = ['title'=>'Особенности', 'type'=>'select-advantages'];
        self::$defaultData = ['title'=>'Не важно', 'active'=>true];
    }
}
