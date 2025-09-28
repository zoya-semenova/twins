<?php

namespace App\Modules\Mop\Services;


class MopTopServices extends AbstractMopServices{

    public function getData($request){

        $select =  $this->repository->getMop();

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
