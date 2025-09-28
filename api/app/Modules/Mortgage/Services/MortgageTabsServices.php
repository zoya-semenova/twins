<?php

namespace App\Modules\Mortgage\Services;

use App\Modules\Mortgage\Services\Content\MortgageTabContent;
use App\Modules\Mortgage\Services\Filters\MortgageSearch;

class MortgageTabsServices extends AbstractMortgageServices{

    protected $select, $selectFilter;

    protected $defaultParamRequest = [
        'group'=>['conditionsId'],
        'sortConditionsOrder'=>['asc'],
    ];

    protected function getData(){

        $this->request->mergeIfMissing($this->defaultParamRequest);

        $classSearch = new MortgageSearch($this->repository->getConditions());
        $this->selectFilter = $classSearch->apply($this->request->all());
        $classDefaultSearch = new MortgageSearch($this->repository->getConditions());
        $this->select = $classDefaultSearch->apply($this->defaultParamRequest);

    }


    public function mortgage(){

        $rezArray = [];
        foreach($this->select AS $data){
            $filter = $this->selectFilter->where("id",$data->id);
            $rezArray[$data->id]= (new MortgageTabContent([
                'data'=>$data,
                'filter'=>$filter
            ]))->toArray();
        }

        return  array_values($rezArray);
    }

}
