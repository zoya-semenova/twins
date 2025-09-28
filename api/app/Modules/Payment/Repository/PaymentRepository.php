<?php

namespace App\Modules\Payment\Repository;

use Illuminate\Support\Facades\DB;

class PaymentRepository{

    public function getPaymentList(){
        $select = DB::table('payment AS p')
                    ->select('p.id',
                            'p.title',
                            'p.text',
                            'fi.id AS icon_id',
                            'fi.name AS icon_name',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS fi', 'fi.id', '=', 'p.icon')
                    ->leftJoin('files AS f', 'f.id', '=', 'p.image')
                    ->orderBy('p.order');
        return $select;
    }

    public function getPaymentTopBlock(){
        $select = DB::table('payment_top_block AS ptb')
                    ->select('ptb.id',
                            'ptb.title',
                            'ptb.text',
                            'f.id AS image_id',
                            'f.name AS image_name')
                    ->leftJoin('files AS f', 'ptb.image', '=', 'f.id')
                    ->first();
        return $select;
    }

}
