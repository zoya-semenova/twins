<?php

namespace App\Modules\Catalog\Services\FieldsData;

use App\Helper\FieldsData\FieldsData;
use App\Modules\Catalog\Services\Params\CatalogFactory;

class Sort implements FieldsData{

    public static function apply($data)
    {
        $rez = [];
        foreach($data AS $key=>$item){
            $rez[] = [
                'id'=>"$key",
                'title'=>$item['title'],
                'value'=>[
                    'field'=>$item['field'],
                    'value'=>$item['value']
                ]
            ];
        };

        return $rez;
    }
}

