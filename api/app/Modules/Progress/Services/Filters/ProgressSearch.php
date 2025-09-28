<?php

namespace App\Modules\Progress\Services\Filters;

use App\Helper\Filters\Searchable;

class ProgressSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
