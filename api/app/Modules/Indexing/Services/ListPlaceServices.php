<?php

namespace App\Modules\Indexing\Services;

use App\Modules\Indexing\Services\Filters\IndexingSearch;

class ListPlaceServices extends AbstractIndexingServices{

    public function getData($place){

        $select = $this->repository->getIndexed();

        foreach($select AS $item){
            $item->index_url = env('APP_URL').$item->index_url;
            if($item->place_type == $place->type){
                $test[$item->index_id] = $item->index_id;
            }
        }
        if(!empty($test)){
            $select = $select->whereNotIn('index_id', $test);
        }

        return $select->all();
    }
}
