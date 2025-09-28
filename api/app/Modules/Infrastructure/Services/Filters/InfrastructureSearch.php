<?php

namespace App\Modules\Infrastructure\Services\Filters;

use App\Helper\Filters\Searchable;

class InfrastructureSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
