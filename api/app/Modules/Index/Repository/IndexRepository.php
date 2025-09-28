<?php

namespace App\Modules\Index\Repository;

use Illuminate\Support\Facades\DB;

class IndexRepository{

    public function getTopBlock(){
        $select = DB::table('cat_complex AS cc')
                    ->select(
                            'cc.num',
                            'cc.text',
                            'cc.link',
                            'cc.date_end',
                            'f.id AS image_id',
                            'f.name AS image_name',
                            'ft.id AS image_tablet_id',
                            'ft.name AS image_tablet_name',
                            'fm.id AS image_mobile_id',
                            'fm.name AS image_mobile_name')
                    ->leftJoin('files AS f', 'cc.image', '=', 'f.id')
                    ->leftJoin('files AS ft', 'cc.image_tablet', '=', 'ft.id')
                    ->leftJoin('files AS fm', 'cc.image_mobile', '=', 'fm.id')
                    ->first();

        return $select;
    }

    public function getImagesBlock(){
        $select = DB::table('index_image_block AS ib')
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

    public function getShield(){
        $select = DB::table('cat_complex_shield')
                    ->select('title')
                    ->orderBy('order')
                    ->pluck('title');
        return $select;
    }

}
