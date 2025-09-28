<?php

namespace App\Modules\Improvement\Services;

use App\Helper\FunctionHelper;

class ImprovementPlanServices extends AbstractImprovementServices{

    public function getData($request){

        $select =  $this->repository->getPlan();

        $rezArray = [];
        foreach($select AS $item){

            $rezArray['title'] =$item->title;
            $imgZoning = \PCG\Files::getPath('/data/images/files/', 'upload', $item->zoning_image_id, $item->zoning_image_name);
            if ($imgZoning) {
                $rezArray['image'] = $imgZoning;
            }

            $rezArray['objects'][$item->image_id]['id'] = $item->image_id;
            $rezArray['objects'][$item->image_id]['title'] = $item->image_title;
        }

        return  FunctionHelper::arrayValues($rezArray);
    }
}
