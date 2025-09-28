<?php

namespace App\Modules\News\Services;

use App\Modules\News\Services\Filters\NewsSearch;

class NewsShowServices extends AbstractNewsServices{

    public function getData($request){

        $classContact = new NewsSearch($this->repository->getShowList());
        $select = $classContact->apply($request->all());

        $rezArray = [];
        foreach ($select as $news) {
            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $news->image_id, $news->image_name);

            $rezArray['id'] = $news->id;
            $rezArray['title'] = $news->title;
            $rezArray['text'] = $news->text;
            $rezArray['date'] = datePrepareToList($news->public_date, 'y', 'n', 'y').' г.';
            $rezArray['promo'] = false;
            $rezArray['img'] = $img ? $img : '';

            if($news->type_id == 2){
                $rezArray['dateEnd'] = $this->getDateFinish($news);
                $rezArray['promo'] = true;
            }
        }

        return  $rezArray;
    }

}
