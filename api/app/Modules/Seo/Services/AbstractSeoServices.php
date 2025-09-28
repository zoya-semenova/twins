<?php

namespace App\Modules\Seo\Services;

use App\Helper\ServicesContentGenerator;
use App\Modules\Seo\Repository\SeoRepository;

abstract class AbstractSeoServices extends ServicesContentGenerator{

    protected $repository, $request;

    public function __construct() {
        $this->repository = new SeoRepository;
        $this->getData();
    }

    abstract protected function getData();
}
