<?php

namespace App\Modules\Seo\Repository;

use Illuminate\Support\Facades\DB;

class SeoRepository{

    public function getSeoTextBlocks(){
        $select = DB::table('seo_text_block AS stb')
                    ->select('stb.id',
                            'stb.title',
                            'stb.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                            ->leftJoin('files AS f', 'f.id','=', 'stb.image')
                    ->orderBy('stb.order')->get();

        return $select;
    }
}
