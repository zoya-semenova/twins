<?php

namespace App\Modules\News\Services;

use App\Helper\FunctionHelper;
use App\Modules\News\Services\Filters\NewsSearch;
use Carbon\Carbon;

class NewsListServices extends AbstractNewsServices{

    public function getData($request){

        $classContact = new NewsSearch($this->repository->getNewsList());
        $select = $classContact->apply($request->all());

        $rezArray = [];
        foreach ($select as $news) {
            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $news->image_preview_id, $news->image_preview_name);
            $rezArray[$news->id]['id'] = $news->id;
            $rezArray[$news->id]['title'] = $news->title;
            $rezArray[$news->id]['date'] = datePrepareToList($news->public_date, 'y', 'n', 'y').' г.'  ;
            $rezArray[$news->id]['link'] = FunctionHelper::getLink($request->sectionsInfo->section_link, $news);
            $rezArray[$news->id]['promo'] = false;
            $rezArray[$news->id]['preview'] = $img ? $img : '';
            if($news->type_id == 2){
                $rezArray[$news->id]['promo'] = true;
                $rezArray[$news->id]['dateFinish'] = $this->getDateFinish($news);
            }

        }

        return  ['list'=>FunctionHelper::arrayValues(array_values($rezArray)), 'paginate'=>$this->getPaginationData($select)];
    }
}
