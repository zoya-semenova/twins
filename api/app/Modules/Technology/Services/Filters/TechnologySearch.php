<?php

namespace App\Modules\Technology\Services\Filters;

use App\Helper\Filters\Searchable;

class TechnologySearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
