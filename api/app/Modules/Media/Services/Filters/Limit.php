<?php

namespace App\Modules\Media\Services\Filters;

use App\Helper\Filters\Filterable;
use Illuminate\Database\Query\Builder;

class Limit implements Filterable{

    public static function apply(Builder $builder, $value)
    {
        return $builder->limit(array_shift($value));
    }

}
