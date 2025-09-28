<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\CheckboxTrait;

class Room implements FilterField{

    use CheckboxTrait;

    protected function setData(){
        self::$param = ['title'=>'Комнат'];
    }
}
