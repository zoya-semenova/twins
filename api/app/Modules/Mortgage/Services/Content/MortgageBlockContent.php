<?php

namespace App\Modules\Mortgage\Services\Content;

use App\Helper\FunctionHelper;
use App\Helper\ServicesContentGenerator;

class MortgageBlockContent extends ServicesContentGenerator{

    protected $data, $bank, $creditData;

    public function __construct($data) {
        $this->data = $data['data'];
        $this->bank = $data['bank'];
        $this->creditData = $data['creditData'];
    }

    public function _id(){
        return  $this->data->id ?? '';
    }

    public function title(){
        return  $this->data->title ?? '';
    }

    public function desc(){
        return  $this->data->desc ?? '';
    }

    public function bank(){
        return  $this->bank;
    }

    public function rate(){
        return  $this->data->rate ?? '';
    }

    public function term(){
        return  $this->data->end_date ?? '';
    }

    public function initialFee(){
        return  $this->data->contribution ?? '';
    }

    public function creditAmount(){
        return  $this->data->max_credit ?? '';
    }

    function payment() {
        $monthlyRate = $this->data->rate/12/100;
        $totalRate = pow((1+$monthlyRate), $this->creditData['year']*12);
        $payment = round($this->creditData['creditSumma']*$monthlyRate*$totalRate/($totalRate-1));
        return $payment;
    }
}
