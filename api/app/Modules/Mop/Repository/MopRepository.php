<?php

namespace App\Modules\Mop\Repository;

use Illuminate\Support\Facades\DB;

class MopRepository{


    public function getText(){
        $select = DB::table('mop_text AS mt')
                    ->select('mt.title',
                            'mt.text',
                            'mti.title AS image_title',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('mop_text_images AS mti', 'mti.mop_text_id', '=', 'mt.id')
                    ->leftJoin('files AS f', 'f.id', '=', 'mti.image')
                    ->where('mt.id', 1)
                    ->orderBy('mti.order', 'ASC')
                    ->get();

        return $select;
    }

    public function getMop(){
        $select = DB::table('mop AS m')
                    ->select('m.id',
                            'm.title',
                            'm.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'm.image', '=', 'f.id')
                    ->first();
        return $select;
    }



}
