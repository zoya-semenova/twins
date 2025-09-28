<?php

namespace App\Modules\About\Services;

use App\Helper\FunctionHelper;


class AboutServices extends AbstractAboutServices{

    public function getData($request){

        $select = $this->repository->getAbout();

        $rezArray['id'] = $select->id;
        $rezArray['title'] = $select->title;
        $rezArray['text'] = $select->text;
        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $select->image_id, $select->image_name);
        if ($img) {
            $rezArray['image'] = $img;
        }

        return $rezArray;
    }
}
