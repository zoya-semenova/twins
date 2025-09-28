<?php

namespace App\Modules\Advantages\Services;

use App\Helper\FunctionHelper;
use App\Modules\Advantages\Services\Content\AdvantagesImagesContent;
use App\Modules\Advantages\Services\Content\AdvantagesListContent;

class AdvantagesListServices extends AbstractAdvantagesServices{

    protected $select, $images;

    protected function getData(){
        $this->select  = $this->repository->getAdvantagesList();
    }

    public function advantages(){

        $rezArray = [];
        foreach ($this->select as $data) {
            $rezArray[$data->id] = (new AdvantagesListContent([
                'data'=>$data
            ]))->toArray();
        }

        return FunctionHelper::arrayValues($rezArray);
    }




}
