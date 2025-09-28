<?php

namespace App\Modules\Improvement\Services;

use App\Helper\FunctionHelper;
use App\Modules\Improvement\Services\Filters\ImprovementSearch;

class ImprovementTopServices extends AbstractImprovementServices{

    public function getData($request){

        $select =  $this->repository->getImprovement();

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
