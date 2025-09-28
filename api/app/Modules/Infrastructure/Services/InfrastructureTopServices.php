<?php

namespace App\Modules\Infrastructure\Services;

use App\Helper\FunctionHelper;
use App\Modules\Infrastructure\Services\Filters\InfrastructureSearch;

class InfrastructureTopServices extends AbstractInfrastructureServices{

    public function getData($request){

        $select =  $this->repository->getInfrastructure();

        $rezArray['id'] = $select->id;
        $rezArray['title'] = $select->title;
        $rezArray['text'] = $select->text;
        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $select->image_id, $select->image_name);
        if ($img) {
            $rezArray['image'] = $img;
        }

        return  $rezArray;
    }

}
