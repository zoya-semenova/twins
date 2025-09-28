<?php

namespace App\Modules\Technology\Repository;

use Illuminate\Support\Facades\DB;

class TechnologyRepository{


    public function getText(){
        $select = DB::table('technology_text AS tt')
                    ->select('tt.title',
                            'tt.text',
                            'tti.title AS image_title',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('technology_text_images AS tti', 'tti.technology_text_id', '=', 'tt.id')
                    ->leftJoin('files AS f', 'f.id', '=', 'tti.image')
                    ->where('tt.id', 1)
                    ->orderBy('tti.order', 'ASC')
                    ->get();

        return $select;
    }

    public function getImagesBlock(){
        $select = DB::table('technology_image_block AS tib')
                    ->select('tib.id',
                            'tib.title',
                            'tib.text',
                            'f.id AS image_id',
                            'f.name AS image_name',
                            'fi.id AS icon_id',
                            'fi.name AS icon_name')
                    ->leftJoin('files AS f', 'tib.image', '=', 'f.id')
                    ->leftJoin('files AS fi', 'tib.icon', '=', 'fi.id')
                    ->orderBy('tib.order')
                    ->get();
        return $select;
    }

    public function getTechnology(){
        $select = DB::table('technology AS t')
                    ->select('t.id',
                            't.title',
                            't.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 't.image', '=', 'f.id')
                    ->first();
        return $select;
    }

    public function getTechnologySlide(){
        $select = DB::table('technology_slider AS ts')
                    ->select('ts.id',
                            'ts.title',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'ts.image', '=', 'f.id')
                    ->orderBy('ts.order')
                    ->get();
        return $select;
    }


}
