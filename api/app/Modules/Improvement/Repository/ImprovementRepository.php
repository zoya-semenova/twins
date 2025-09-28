<?php

namespace App\Modules\Improvement\Repository;

use Illuminate\Support\Facades\DB;

class ImprovementRepository{

    public function getPlan(){
        $select = DB::table('improvement_zoning AS iz')
                    ->select('iz.title',
                            'izi.id AS image_id',
                            'izi.title AS image_title',
                            'fz.id AS zoning_image_id',
                            'fz.name AS zoning_image_name',)
                    ->leftJoin('improvement_zoning_images AS izi', 'izi.improvement_zoning_id', '=', 'iz.id')
                    ->leftJoin('files AS fz', 'fz.id', '=', 'iz.image')
                    ->where('iz.id', 1)
                    ->orderBy('izi.order', 'ASC')
                    ->get();

        return $select;
    }

    public function getImagesBlock(){
        $select = DB::table('improvement_image_block AS ib')
                    ->select('ib.id',
                            'ib.title',
                            'ib.text',
                            'f.id AS image_id',
                            'f.name AS image_name',
                            'fi.id AS icon_id',
                            'fi.name AS icon_name')
                    ->leftJoin('files AS f', 'ib.image', '=', 'f.id')
                    ->leftJoin('files AS fi', 'ib.icon', '=', 'fi.id')
                    ->orderBy('ib.order')
                    ->get();
        return $select;
    }

    public function getImprovement(){
        $select = DB::table('improvement AS i')
                    ->select('i.id',
                            'i.title',
                            'i.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'i.image', '=', 'f.id')
                    ->first();
        return $select;
    }

    public function getImprovementSlide(){
        $select = DB::table('improvement_slider AS is')
                    ->select('is.id',
                            'is.title',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'is.image', '=', 'f.id')
                    ->orderBy('is.order')
                    ->get();
        return $select;
    }


}
