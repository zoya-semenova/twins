<?php

namespace App\Modules\Improvement\Services\Filters;

use App\Helper\Filters\Searchable;

class ImprovementSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
