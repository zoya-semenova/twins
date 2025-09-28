<?php

namespace App\Modules\MacroCRM\Repository;

use Illuminate\Support\Facades\DB;

class MacroCRMRepository{

       public function getStatus(){
        $select = DB::table('cat_status AS s')
                    ->select('s.id',
                            's.title',
                            's.name')
                    ->get();

        return $select;
    }

    public function getCatalogSelect(){
        $select = DB::table('cat_turn AS ct')
                        ->select(
                            'ct.id AS turn_id',
                            'tc.crm AS turn_crm_id',
                            'tc.cat_view_id AS turn_view_id',
                            'cvt.crm AS crm_view_name',

                            'cf.id AS floor_id',
                            'cf.num AS floor_num',

                            'cfa.id AS flat_id',
                            'cfa.num AS flat_num',
                            'cfa.room AS flat_room',
                            'cfa.price AS flat_price',
                            'cfa.price_action AS flat_price_action',
                            'cfa.area AS flat_area')
                        ->leftJoin('turn_crm AS tc', 'tc.cat_turn_id','=', 'ct.id')
                        ->leftJoin('cat_section AS cs', 'cs.cat_turn_id','=', 'ct.id')
                        ->leftJoin('cat_floor AS cf', 'cf.cat_section_id','=', 'cs.id')
                        ->join('cat_flat AS cfa', 'cfa.cat_floor_id','=', 'cf.id')
                        ->leftJoin('cat_view AS cv', 'cv.id','=', 'cfa.cat_view_id')
                        ->leftJoin('cat_status AS cst', 'cst.id','=', 'cfa.cat_status_id')
                        ->join('cat_view AS cvt', function ($join) {
                            $join->on('cvt.id', '=', 'tc.cat_view_id')
                                 ->on('cv.id', '=', 'cvt.id');
                        })
                        ->whereNotNull('tc.crm')
                        ->orderBy('ct.num')
                        ->orderBy('cs.num')
                        ->orderBy('cf.num')
                        ->orderBy('cfa.num')
                        ->get();

        return $select;
    }

    public function onDuplicateKeyUpdateCrmPremises($flat){
        DB::table('crm_flat')->updateOrInsert(
            [
                'flat_id' => $flat['id'],
            ],
            [
                'flat_id' => $flat['id'],
                'floor' => $flat['floor_num'],
                'entrance' => $flat['entrance'],
                'num'=> $flat['num'],
                'area'=> $flat['area'],
                'price'=> $flat['price'],
                'price_action'=> $flat['price_action'],
                'room'=> $flat['rooms'],
                'type'=> $flat['type'],
                'parent_id'=> $flat['parent_id'],
                'status'=> $flat['status'],
                'exist'=> 'y',
            ]
        );
    }

    public function updateFlat($flatId, $flatData){
        DB::table('cat_flat')
            ->where('id', $flatId)
            ->update(['area' => $flatData->area,
                    'cat_status_id' => $flatData->status,
                    'price'=> $flatData->price,
                    'price_action'=> $flatData->price_action,
                    'crm'=> $flatData->id
                ]);
    }

    public function clearNotExistCrmFlat(){
        DB::table('crm_flat')->where('exist', 'n')->delete();
    }


    public function updateZeroingCrmFlatId(){
        DB::table('cat_flat')
            ->update(['crm'=>'']);
        DB::table('crm_flat')
            ->update(['exist'=>'n']);
    }


}
