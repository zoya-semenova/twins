<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Repository\CatalogRepository;
use stdClass;

abstract class AbstractCatalogServices{

    protected  $repository;

    protected $defaultParamRequest = [
        'sortTurnNum'=>['asc'],
        'sortSectionNum'=>['asc'],
        'sortFloorNum'=>['asc'],
        'sortFlatOrder'=>['asc'],
        'sortFlatNum'=>['asc']
    ];

    public function __construct(CatalogRepository $jobRepository) {
        $this->repository = $jobRepository;
    }

    protected function addDefaultParam($request, $paramKey){
        if(!empty($request->get($paramKey))){
            $this->defaultParamRequest = array_merge(
                $this->defaultParamRequest,
                [$paramKey=>$request->get($paramKey)
            ]);
        }
    }

    protected function getPaginationData($select){
        $paginate = [];

        if($select instanceof \Illuminate\Pagination\LengthAwarePaginator){
            $nextCountItem = $select->total()-$select->lastItem();
            $paginate['remainderValue'] = $nextCountItem;
        }
        return !empty($paginate) ? $paginate : new stdClass();
    }
}
