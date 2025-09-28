<?php

namespace App\Modules\Payment\Services\Filters;

use App\Helper\Filters\Searchable;

class PaymentSearch extends Searchable
{
    public function getIdData($param){
        $columnKey = $this->queryCollection->pluck($param);
        return $columnKey->all();
    }
}
