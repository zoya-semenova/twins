<?php

namespace App\Modules\Progress\Services;

use App\Helper\FunctionHelper;
use App\Modules\Catalog\Services\Params\CatalogFactory;
use App\Modules\Progress\Services\Filters\ProgressSearch;
use Carbon\Carbon;

class ProgressListServices extends AbstractProgressServices{

    public function getData($request){

        $classContact = new ProgressSearch($this->repository->getProgress());
        $select = $classContact->apply($request->all());
        $selectCountImage = $this->repository->getImageProgressCount();

        $rezArray = [];
        foreach ($select as $data) {
            $rezArray[$data->id]['id'] = $data->id;
            $rezArray[$data->id]['title'] = $data->title;
            $rezArray[$data->id]['count'] = $selectCountImage->firstWhere('id', $data->id)->count;
            $image = \PCG\Files::getPath('/data/images/files/', 'upload', $data->preview_id, $data->preview_name);
            if($image){
                $rezArray[$data->id]['image'] = $image;
            }

        }

        return  FunctionHelper::arrayValues($rezArray);
    }



}
