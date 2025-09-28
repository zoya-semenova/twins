<?php

namespace App\Helper\Filters\ParamTraits;

use Illuminate\Database\Query\Builder;

trait RangeTrait{

    static $field  = null;

    abstract static function setField();

    public static function apply(Builder $builder, $value)
    {
        self::setField();
        /**
         * Для правильности запроса преобразовываю строковые значения в числовые.
         */
        if(is_array($value)){
            $valueFix = [];
            foreach($value AS $val){
                if(is_numeric($val)){
                    if ((int)$val == $val) {
                        $valueFix[] = (int)$val;
                    } else {
                        $valueFix[] = (float)$val;
                    }
                }else{
                    $valueFix[] = $val;
                }

            }
        }
        $value = !empty($valueFix) ? $valueFix : $value;

        if(is_array(self::$field) && count(self::$field) == 2){
            $fieldArray = self::$field;
            $builder->whereRaw("(IF({$fieldArray[1]} <> 0, {$fieldArray[1]}, {$fieldArray[0]}) >= $value[0]
                        AND IF({$fieldArray[1]} <> 0, {$fieldArray[1]}, {$fieldArray[0]}) <=  $value[1])");

        }else{
            $builder->whereBetween(self::$field, $value);
        }


        return $builder;
    }


}
