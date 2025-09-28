<?php

namespace App\Modules\Technology\Services;


class TechnologyTopServices extends AbstractTechnologyServices{

    public function getData($request){

        $select =  $this->repository->getTechnology();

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
