<?php

namespace App\Helper\Filters\ParamTraits;

use Illuminate\Database\Query\Builder;

trait Grouping{

    static $field  = null;

    abstract static function setField();

    public static function apply(Builder $builder, $value)
    {
        self::setField();

        if(is_array(self::$field)){
            foreach($value AS $val){
                if(isset(self::$field[$val])){
                    $builder->groupByRaw(self::$field[$val]);
                }
            }
        }

        return $builder;

    }

}
