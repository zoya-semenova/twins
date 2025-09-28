<?php

namespace App\Modules\Index\Services;

use App\Helper\FunctionHelper;

class IndexImagesServices extends AbstractIndexServices{

    public function getData($request){

        $select =  $this->repository->getImagesBlock();

        $rezArray = [];
        foreach($select AS $item){
            $rezArray[$item->id]['id'] = $item->id;
            $rezArray[$item->id]['title'] = $item->title;
            $rezArray[$item->id]['text'] = $item->text;

            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $item->image_id, $item->image_name);
            if ($img) {
                $rezArray[$item->id]['image'] = $img;
            }
            $icon = \PCG\Files::getPath('/data/images/files/', 'upload', $item->icon_id, $item->icon_name);
            if ($icon) {
                $rezArray[$item->id]['icon'] = $icon;
            }
        }

        return  array_values($rezArray);
    }

}
