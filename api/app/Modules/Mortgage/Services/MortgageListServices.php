<?php

namespace App\Modules\Mortgage\Services;

use App\Modules\Mortgage\Services\Content\MortgageBankContent;
use App\Modules\Mortgage\Services\Content\MortgageBlockContent;
use App\Modules\Mortgage\Services\Content\MortgageTabContent;
use App\Modules\Mortgage\Services\Filters\MortgageSearch;

class MortgageListServices extends AbstractMortgageServices{

    protected $select, $selectFilter;

    protected $defaultParamRequest = [
        //'group'=>['conditionsId'],
        //'sortConditionsOrder'=>['asc'],
    ];

    protected function getData(){

        $this->request->mergeIfMissing($this->defaultParamRequest);

        $classSearch = new MortgageSearch($this->repository->getMortgageList());
        $this->select = $classSearch->apply($this->request->all());
        //dd($this->select);
    }


    public function mortgage(){

        $rezArray = [];
        foreach($this->select AS $data){
            $bank = (new MortgageBankContent($data))->toArray();
            $rezArray[$data->id]= (new MortgageBlockContent([
                'data'=>$data,
                'bank'=>$bank,
                'creditData'=>[
                    'year'=>$this->request->input('term')[0],
                    'creditSumma'=>$this->request->input('credit')[0],
                ]
            ]))->toArray();
        }

        return  array_values($rezArray);
    }

    public function paginate(){
        return $this->getPaginationData($this->select);
    }


}
