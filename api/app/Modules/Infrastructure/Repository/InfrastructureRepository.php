<?php

namespace App\Modules\Infrastructure\Repository;

use Illuminate\Support\Facades\DB;

class InfrastructureRepository{

    public function getInfrastructureList(){
        $select = DB::table('infrastructure_object AS i')
                    ->select('i.id',
                            'ci.title AS category',
                            'ci.id AS categoryId',
                            'i.longitude',
                            'i.latitude',
                            'i.title',
                            'i.address',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('cat_infrastructure AS ci', 'i.cat_infrastructure_id', '=', 'ci.id')
                    ->leftJoin('files AS f', 'ci.image', '=', 'f.id');

        return $select;
    }


    public function getWalkingDistance(){
        $select = DB::table('infrastructure_walking_distance AS iwd')
                    ->select('iwd.title',
                            'iwd.text',
                            'i.title AS image_title',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('infrastructure_walking_distance_images AS i', 'i.infrastructure_walking_distance_id', '=', 'iwd.id')
                    ->leftJoin('files AS f', 'f.id', '=', 'i.image')
                    ->where('iwd.id', 1)
                    ->orderBy('i.order', 'ASC')
                    ->get();

        return $select;
    }

    public function getImagesBlock(){
        $select = DB::table('infrastructure_image_block AS ib')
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

    public function getInfrastructure(){
        $select = DB::table('infrastructure AS i')
                    ->select('i.id',
                            'i.title',
                            'i.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'i.image', '=', 'f.id')
                    ->first();
        return $select;
    }


    public function getWalkingDistanceSlide(){
        $select = DB::table('infrastructure_slider AS is')
                    ->select('is.id',
                            'is.title',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'is.image', '=', 'f.id')
                    ->get();
        return $select;
    }

    public function getComplexCoordinate(){
        $select = DB::table('cat_complex AS cc')
                    ->select('cc.longitude',
                            'cc.latitude',
                            'cc.zoom')
                    ->first();
        return $select;
    }

}
