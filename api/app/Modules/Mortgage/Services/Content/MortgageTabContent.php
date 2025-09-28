<?php

namespace App\Modules\Mortgage\Services\Content;

use App\Helper\FunctionHelper;
use App\Helper\ServicesContentGenerator;

class MortgageTabContent extends ServicesContentGenerator{

    protected $data, $filter;

    public function __construct($data) {
        $this->data = $data['data'];
        $this->filter = $data['filter'];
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

    public function _disabled(){
        return  $this->filter->isEmpty() ? true : false;
    }
}
