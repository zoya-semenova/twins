<?php

namespace App\Modules\Infrastructure\Services;

use App\Helper\FunctionHelper;

class InfrastructureWalkingDistanceServices extends AbstractInfrastructureServices{

    public function getData($request){

        $select = $this->repository->getWalkingDistance();

        $rezArray = [];
        foreach($select AS $item){

            $rezArray['title'] =$item->title;
            $rezArray['text'] =$item->text;

            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $item->image_id, $item->image_name);
            if ($img) {
                $rezArray['images'][$item->image_id]['id'] = $item->image_id;
                $rezArray['images'][$item->image_id]['title'] = $item->image_title;
                $rezArray['images'][$item->image_id]['image'] = $img;
            }

        }

        return  FunctionHelper::arrayValues($rezArray);
    }

}
