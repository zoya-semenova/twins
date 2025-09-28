<?php

namespace App\Modules\Mortgage\Services;

use App\Helper\ServicesContentGenerator;
use App\Modules\Mortgage\Repository\MortgageRepository;
use Illuminate\Http\Request;

abstract class AbstractMortgageServices extends ServicesContentGenerator{

    protected $repository, $request;

    public function __construct(Request $request) {
        $this->repository = new MortgageRepository;
        $this->request = $request;
        /**
         * Добавить дефолтные значения на случай пустого запроса.
         */
        if($request->has('flatId')){
            $flatPrice = $this->repository->getOneFlatPrice($this->request->input('flatId'));
            $request->mergeIfMissing(['price'=>[$flatPrice]]);
        }
        if($request->has('price') && $request->has('initialFee')){
            $price = $this->request->input('price');
            $initialFee = $this->request->input('initialFee');
            $credit = $price[0]-$initialFee[0];
            $percentFee = $initialFee[0]/$price[0]*100;
            $this->request->mergeIfMissing(['credit'=>[$credit]]);
            $this->request->mergeIfMissing(['percentFee'=>[$percentFee]]);
        }

        $this->getData();
    }

    abstract protected function getData();

    protected function getPaginationData($select){
        $paginate = [];
        $paginate['remainderValue'] = 0;
        if($select instanceof \Illuminate\Pagination\LengthAwarePaginator){
            $nextCountItem = $select->total()-$select->lastItem();
            $paginate['remainderValue'] = $nextCountItem;
        }
        return $paginate;
    }
}
