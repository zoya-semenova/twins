<?php

namespace App\Modules\Catalog\Services;

class CatalogStatusServices extends AbstractCatalogServices{

    public function getData(){
        $select =  $this->repository->getStatus();

        $rez = [];
        foreach($select AS $data){
            $rez[$data->name]['_id'] = (string)$data->id;
            $rez[$data->name]['_name'] = $data->name;
        }

        return $rez;
    }
}
