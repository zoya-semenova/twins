<?php

namespace App\Modules\Finishing\Repository;

use Illuminate\Support\Facades\DB;

class FinishingRepository{


    public function getDefault(){
        $select = DB::table('finishing_default AS fd')
                    ->select('fd.title',
                            'fd.text',
                            'fdi.title AS image_title',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('finishing_default_images AS fdi', 'fdi.finishing_default_id', '=', 'fd.id')
                    ->leftJoin('files AS f', 'f.id', '=', 'fdi.image')
                    ->where('fd.id', 1)
                    ->orderBy('fdi.order', 'ASC')
                    ->get();

        return $select;
    }

    public function getImagesBlock(){
        $select = DB::table('finishing_image_block AS fib')
                    ->select('fib.id',
                            'fib.title',
                            'fib.text',
                            'f.id AS image_id',
                            'f.name AS image_name',
                            'fi.id AS icon_id',
                            'fi.name AS icon_name')
                    ->leftJoin('files AS f', 'fib.image', '=', 'f.id')
                    ->leftJoin('files AS fi', 'fib.icon', '=', 'fi.id')
                    ->orderBy('fib.order')
                    ->get();
        return $select;
    }

    public function getFinishing(){
        $select = DB::table('finishing AS fin')
                    ->select('fin.id',
                            'fin.title',
                            'fin.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'fin.image', '=', 'f.id')
                    ->first();
        return $select;
    }


}
