<?php

namespace App\Helper\Filters\ParamTraits;

use Illuminate\Database\Query\Builder;

trait OrTrait{

    static $field  = null;

    abstract static function setField();

    public static function apply(Builder $builder, $value)
    {
        self::setField();

        if(is_array(self::$field)){
            foreach(self::$field AS $keyField=>$field){
                foreach($value AS $keyVal=>$val){
                    if($keyField == 0 && $keyVal == 0){
                        $builder->where($field,$val);
                    }else{
                        $builder->orWhere($field,$val);
                    }

                }
            }
        }

        return $builder;
    }

}
