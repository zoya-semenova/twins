<?php

namespace App\Modules\Index\Services\Filters;

use App\Helper\Filters\Searchable;

class IndexSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
