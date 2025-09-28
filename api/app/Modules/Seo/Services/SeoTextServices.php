<?php

namespace App\Modules\Seo\Services;

use App\Helper\FunctionHelper;
use App\Modules\Seo\Services\Content\SeoTextContent;

class SeoTextServices extends AbstractSeoServices{

    protected $select, $images;

    protected function getData(){
        $this->select  = $this->repository->getSeoTextBlocks();
    }

    public function text(){

        $rezArray = [];
        foreach ($this->select as $data) {
            $rezArray[$data->id] = (new SeoTextContent($data))->toArray();
        }

        return FunctionHelper::arrayValues($rezArray);
    }




}
