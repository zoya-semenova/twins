<?php

namespace App\Modules\Finishing\Services;


class FinishingTopServices extends AbstractFinishingServices{

    public function getData($request){

        $select =  $this->repository->getFinishing();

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
