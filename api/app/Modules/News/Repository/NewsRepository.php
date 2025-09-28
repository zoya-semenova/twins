<?php

namespace App\Modules\News\Repository;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class NewsRepository{

    public function getNewsList(){
        $select = $this->newsSelect();
        return $select;
    }

    protected function newsSelect(){
        $select = DB::table('news AS n')
                    ->select('n.*',
                            'nt.id AS type_id',
                            'nt.title AS type_title',
                            'fp.id AS image_preview_id',
                            'fp.name AS image_preview_name')
                    ->leftJoin('news_type AS nt', 'n.news_type_id', '=', 'nt.id')
                    ->leftJoin('files AS fp', 'fp.id','=', 'n.preview_image')
                    ->orderBy('n.public_date', 'desc');

        return $select;
    }

    public function getShowList(){
        $select = $this->newsSelect();
        $select->addSelect( 'f.id AS image_id',
                            'f.name AS image_name')
                ->leftJoin('files AS f', 'f.id','=', 'n.image');

        return $select;
    }

}
