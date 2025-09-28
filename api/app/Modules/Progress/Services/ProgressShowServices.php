<?php

namespace App\Modules\Progress\Services;

use App\Helper\FunctionHelper;
use App\Modules\Catalog\Services\Params\CatalogFactory;
use App\Modules\Progress\Services\Filters\ProgressSearch;

class ProgressShowServices extends AbstractProgressServices{

    public function getData($request){

        $classImages = new ProgressSearch($this->repository->getImageProgress());
        $selectImages = $classImages->apply($request->all());

        $rezArray = [];
        foreach ($selectImages as $data) {
            $img = \PCG\Files::getPath('/data/images/progress_images/', 'upload', $data->id, $data->id, 'unknown');
            $rezArray['id'] = $data->progress_id;
            $rezArray['title'] = $data->title;
            if($img){
                $rezArray['images'][$data->id]['id'] = $data->id;
                $rezArray['images'][$data->id]['image'] = $img;
            }
        }

        return  FunctionHelper::arrayValues($rezArray);
    }

}
