<?php

namespace App\Modules\Advantages\Services;

use App\Helper\ServicesContentGenerator;
use App\Modules\Advantages\Repository\AdvantagesRepository;

abstract class AbstractAdvantagesServices extends ServicesContentGenerator{

    protected $repository, $request;

    public function __construct() {
        $this->repository = new AdvantagesRepository;
        $this->getData();
    }

    abstract protected function getData();
}
