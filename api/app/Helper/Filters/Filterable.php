<?php

namespace App\Helper\Filters;

use Illuminate\Database\Query\Builder;

/**
 * Интерфейс для формирования каждого отдельного фильтра.
 *
 */
interface Filterable{
    public static function apply(Builder $dbQuery, $value);
}
