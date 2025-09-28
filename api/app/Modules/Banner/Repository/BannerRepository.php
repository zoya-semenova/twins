<?php

namespace App\Modules\Banner\Repository;

use Illuminate\Support\Facades\DB;

class BannerRepository{

    public function getBanner(){
        $select = DB::table('banner AS b')
                    ->select('b.id',
                            'b.title',
                            'b.sub_title',
                            'b.text',
                            'b.button_title',
                            'b.show')
                    ->where('b.show', 'y')
                    ->first();
        return $select;
    }

}
