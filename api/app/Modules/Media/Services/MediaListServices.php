<?php

namespace App\Modules\Media\Services;

use App\Helper\FunctionHelper;
use App\Modules\Media\Services\Filters\MediaSearch;

class MediaListServices extends AbstractMediaServices{

    public function getData($request){

        $classContact = new MediaSearch($this->repository->getMediaList());
        $select = $classContact->apply($request->all());

        $rezArray = [];
        foreach ($select as $media) {
            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $media->image_preview_id, $media->image_preview_name);
            $rezArray[$media->id]['_id'] = $media->id;
            $rezArray[$media->id]['source'] = $media->platform_title;
            $rezArray[$media->id]['title'] = $media->title;
            $rezArray[$media->id]['date'] = datePrepareToList($media->date, 'y', 'n', 'y').' г.'  ;
            $rezArray[$media->id]['link'] = $media->link;
            $rezArray[$media->id]['preview'] = $img ? $img : '';
        }

        return  ['list'=>FunctionHelper::arrayValues(array_values($rezArray)), 'paginate'=>$this->getPaginationData($select)];
    }
}
