<?php

namespace App\Modules\Mortgage\Services\Content;

use App\Helper\FunctionHelper;
use App\Helper\ServicesContentGenerator;

class MortgageBankContent extends ServicesContentGenerator{

    protected $data, $bank, $creditData;

    public function __construct($data) {
        $this->data = $data;
    }

    public function title(){
        return  $this->data->bank_title;
    }

    public function logo(){
        $rez = FunctionHelper::fileImagePath($this->data->bank_image_id, $this->data->bank_image_name);
        return  $rez;
    }
}
