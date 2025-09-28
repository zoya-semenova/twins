<?php

namespace App\Modules\Mortgage\Services;

use App\Modules\Mortgage\Services\FieldsData\CatalogFieldsData;
use App\Modules\Mortgage\Services\FieldsData\MortgageFieldsData;
use App\Modules\Mortgage\Services\FilterFields\CatalogFilterFields;
use App\Modules\Mortgage\Services\FilterFields\MortgageFilterFields;
use App\Modules\Mortgage\Services\Filters\CatalogSearch;

class FilterFieldsServices extends AbstractMortgageServices{

    protected $filterFields = [ 'price','term'];
    protected $selectSearch;

    protected function getData(){
      $flatPrice = $this->repository->getFlatPrice();
      $maxTerm = $this->repository->getMaxTerm();
      
      $this->selectSearch = collect([
        'minPrice'=>$flatPrice->min,
        'maxPrice'=>$flatPrice->max,
        'minTerm'=>1,
        'maxTerm'=>$maxTerm
      ]);  

    } 

    public function field(){
      $classFieldsData = new MortgageFieldsData();
      $classField = new MortgageFilterFields($this->filterFields);

      $fieldsData = $classFieldsData->apply(
              $classField->getFilterArray(),
              $this->request,
              $this->selectSearch,
              $this->selectSearch);
              
      $select = $classField->apply($fieldsData);

      return $select;
  }


}
