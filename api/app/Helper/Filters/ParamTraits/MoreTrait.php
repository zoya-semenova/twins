<?php

namespace App\Helper\Filters\ParamTraits;

use Illuminate\Database\Query\Builder;

trait MoreTrait{

    static $field  = null;

    abstract static function setField();

    public static function apply(Builder $builder, $value)
    {
        self::setField();
        $valueCollect = collect($value);
        $value = $valueCollect->filter(function($data, $key) {
            return  !empty($data);
        });
   
        if(empty($value->all()))return $builder;
        foreach($value->all() AS $data){
            $builder->where(self::$field, '>=' , $data);
        }
        return $builder;
    }

}
