<?php

namespace App\Modules\Indexing\Services;

use App\Modules\Indexing\Services\Filters\IndexingSearch;

class PlacesServices extends AbstractIndexingServices{

    public function getData(){
        $select = $this->repository->getPlace();

        return $select;
    }
}
