<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Services\FieldsData\CatalogFieldsData;
use App\Modules\Catalog\Services\FilterFields\CatalogFilterFields;
use App\Modules\Catalog\Services\Filters\CatalogSearch;

class SortFilterFieldsServices extends AbstractCatalogServices{

    private $fieldArray = [
        [
            'title'=>'По умолчанию',
            'field'=>'',
            'value'=>''
        ],
        [
            'title'=>'По возрастанию цены',
            'field'=>'sortPrice',
            'value'=>'asc'
        ],
        [
            'title'=>'По убыванию цены',
            'field'=>'sortPrice',
            'value'=>'desc'
        ],
        [
            'title'=>'По возрастанию комнат',
            'field'=>'sortRoom',
            'value'=>'asc'
        ],
        [
            'title'=>'По убыванию комнат',
            'field'=>'sortRoom',
            'value'=>'desc'
        ],
        [
            'title'=>'По возрастанию этажа',
            'field'=>'sortFloor',
            'value'=>'asc'
        ],
        [
            'title'=>'По убыванию этажа',
            'field'=>'sortFloor',
            'value'=>'desc'
        ],
        [
            'title'=>'По возрастанию площади',
            'field'=>'sortArea',
            'value'=>'asc'
        ],
        [
            'title'=>'По убыванию площади',
            'field'=>'sortArea',
            'value'=>'desc'
        ],
    ];


    protected $filterFields = ['sort'];

    public function getData($request){

        $classFieldsData = new CatalogFieldsData();
        $classField = new CatalogFilterFields($this->filterFields);

        $fieldsData = $classFieldsData->apply($classField->getFilterArray(), $request, collect($this->fieldArray), collect($this->fieldArray));

        $select = $classField->apply($fieldsData);

        return ['sort'=>$select[0]];
    }
}
