<?php

namespace App\Helper\Filters\ParamTraits;

use Illuminate\Database\Query\Builder;

trait InZeroTrait {

    static $field  = null;

    abstract static function setField();

    public static function apply(Builder $builder, $value)
    {
        self::setField();
        $valueCollect = collect($value);
        $value = $valueCollect->filter(function($data, $key) {
            return isset($data);
        });

        if(empty($value->all()))return $builder;
        return $builder->whereIn(self::$field, $value->all());
    }

}
