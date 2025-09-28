<?php

namespace App\Modules\Finishing\Services\Filters;

use App\Helper\Filters\Searchable;

class FinishingSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
