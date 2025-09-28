<?php

namespace App\Modules\Media\Services\Filters;

use App\Helper\Filters\Searchable;

class MediaSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
