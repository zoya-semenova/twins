<?php

namespace App\Modules\About\Repository;

use Illuminate\Support\Facades\DB;

class AboutRepository{

    public function getAbout(){
        $select = DB::table('about AS a')
                    ->select('a.id',
                            'a.title',
                            'a.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'f.id', '=', 'a.image')
                    ->first();
        return $select;
    }

}
