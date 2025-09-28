<?php

namespace App\Modules\Catalog\Services\FilterFields;

use App\Helper\FilterFields\FilterField;
use App\Helper\FilterFields\ParamTraits\SelectTrait;

class ViewId implements FilterField{

    use SelectTrait;

    protected function setData(){
        self::$param = ['title'=>'Купить'];
    }
}
