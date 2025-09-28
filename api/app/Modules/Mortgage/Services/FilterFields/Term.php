<?php

namespace App\Modules\Mortgage\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\OneRangeTrait;

class Term implements FilterField{

    use OneRangeTrait;

    protected function setData(){
        self::$param = [
            'title'=>'Срок ипотеки',
            'position'=>1
        ];
    }

}
