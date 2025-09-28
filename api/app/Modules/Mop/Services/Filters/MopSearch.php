<?php

namespace App\Modules\Mop\Services\Filters;

use App\Helper\Filters\Searchable;

class MopSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
