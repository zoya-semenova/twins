<?php

namespace App\Modules\Catalog\Services\Filters;

use App\Helper\Filters\Searchable;

class CatalogSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
