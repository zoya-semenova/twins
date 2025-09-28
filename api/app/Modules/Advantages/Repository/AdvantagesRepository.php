<?php

namespace App\Modules\Advantages\Repository;

use Illuminate\Support\Facades\DB;

class AdvantagesRepository{

    public function getAdvantagesList(){
        $select = DB::table('advantages AS a')
                    ->select('a.id',
                            'a.title',
                            'a.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                            ->leftJoin('files AS f', 'f.id','=', 'a.image')
                    ->orderBy('a.order')->get();

        return $select;
    }
}
