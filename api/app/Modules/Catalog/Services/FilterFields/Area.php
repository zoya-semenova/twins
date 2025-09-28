<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\RangeTrait;

class Area implements FilterField{

    use RangeTrait;

    protected function setData(){
        self::$param = ['title'=>'Площадь','step'=>0.01];
    }

}
