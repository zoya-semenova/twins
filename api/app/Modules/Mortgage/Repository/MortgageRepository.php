<?php

namespace App\Modules\Mortgage\Repository;

use Illuminate\Support\Facades\DB;

class MortgageRepository{

    public function getConditions(){
        $select = DB::table('conditions AS c')
                    ->select('c.id',
                            'c.title',
                            'c.desc',
                            'm.max_credit')
                    ->leftJoin('conditions_view AS cv', 'cv.conditions_id','=', 'c.id')
                    ->leftJoin('mortgage AS m', 'm.id','=', 'cv.mortgage_id');
        return $select;
    }

    public function getMortgageList(){
        $select = DB::table('mortgage AS m')
                    ->select('m.id',
                            'm.title',
                            'm.rate',
                            'm.contribution',
                            'm.max_credit',
                            'm.end_date',
                            'm.desc',
                            'b.id AS bank_id',
                            'b.title AS bank_title',
                            'fb.id AS bank_image_id',
                            'fb.name AS bank_image_name')
                    ->leftJoin('bank AS b', 'm.bank_id','=', 'b.id')
                    ->leftJoin('files AS fb', 'b.image','=', 'fb.id')
                    ->leftJoin('conditions_view AS cv', 'cv.mortgage_id','=', 'm.id');
        return $select;
    }

    public function getFlatPrice(){
        $select = DB::table('cat_flat')
                    ->selectRaw('
                            MAX(IF(price_action <> 0 && price_action > price, price_action, price)) as max, 
                            MIN(IF(price_action <> 0 && price_action < price, price_action, price)) AS min')
                    ->where('cat_view_id', '1')
                    ->first();
        return $select;
    }

    public function getMaxTerm(){
        $select = DB::table('mortgage AS m')
                    ->max('end_date');
        return $select;
    }

    public function getOneFlatPrice($flatId){
        $select = DB::table('cat_flat')
                ->selectRaw('IF(price_action > 0, price_action, price) AS min')
                ->where('id', $flatId)
                ->value('min');

        return $select;
    }

}
