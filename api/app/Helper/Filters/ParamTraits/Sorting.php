<?php

namespace App\Helper\Filters\ParamTraits;

use Illuminate\Database\Query\Builder;

trait Sorting{

    static $field  = null;

    abstract static function setField();

    public static function apply(Builder $builder, $value)
    {
        self::setField();

        if(is_array(self::$field)){
            foreach(self::$field AS $field){
                foreach($value AS $val){
                    $builder->orderByRaw("{$field}+0 {$val}");
                }
            }
        }else{
            foreach($value AS $val){
                $builder->orderByRaw(self::$field."+0 {$val}");
            }
        }

        return $builder;

    }

}
