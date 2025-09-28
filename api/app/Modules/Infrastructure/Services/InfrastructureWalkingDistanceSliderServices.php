<?php

namespace App\Modules\Infrastructure\Services;

use App\Helper\FunctionHelper;

class InfrastructureWalkingDistanceSliderServices extends AbstractInfrastructureServices{

    public function getData($request){

        $select = $this->repository->getWalkingDistanceSlide();

        $rezArray = [];
        foreach($select AS $item){
            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $item->image_id, $item->image_name);
            if ($img) {
                $rezArray[$item->image_id]['id'] = $item->id;
                $rezArray[$item->image_id]['title'] = $item->title;
                $rezArray[$item->image_id]['image'] = $img;
            }

        }

        return  FunctionHelper::arrayValues($rezArray);
    }

}
