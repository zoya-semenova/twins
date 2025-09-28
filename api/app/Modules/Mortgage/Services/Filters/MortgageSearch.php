<?php

namespace App\Modules\Mortgage\Services\Filters;

use App\Helper\Filters\Searchable;

class MortgageSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
