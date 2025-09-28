<?php

namespace App\Modules\News\Services\Filters;

use App\Helper\Filters\Searchable;

class NewsSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
