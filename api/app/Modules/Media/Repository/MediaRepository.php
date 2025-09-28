<?php

namespace App\Modules\Media\Repository;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MediaRepository{

    public function getMediaList(){
        $select = $this->newsSelect();
        return $select;
    }

    protected function newsSelect(){
        $select = DB::table('media AS m')
                    ->select('m.*',
                            'mp.id AS platform_id',
                            'mp.title AS platform_title',
                            'fp.id AS image_preview_id',
                            'fp.name AS image_preview_name')
                    ->leftJoin('media_platform AS mp', 'm.media_platform_id', '=', 'mp.id')
                    ->leftJoin('files AS fp', 'fp.id','=', 'm.preview_image')
                    ->orderBy('m.date', 'desc');
        return $select;
    }

}
