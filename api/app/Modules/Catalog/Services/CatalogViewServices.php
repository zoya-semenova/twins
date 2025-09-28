<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Services\FieldsData\CatalogFieldsData;
use App\Modules\Catalog\Services\FilterFields\CatalogFilterFields;
use App\Modules\Catalog\Services\Filters\CatalogSearch;

class CatalogViewServices extends AbstractCatalogServices{

    public function getData(){

        $select =  $this->repository->getView();
        $rez = [];
        foreach($select AS $data){
            $rez[$data->name]['_id'] = (string) $data->id;
            $rez[$data->name]['_name'] = $data->name;
            $rez[$data->name]['title'] = $data->title;
        }

        return $rez;
    }
}
