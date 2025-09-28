<?php

namespace App\Modules\Indexing\Repository;

use Illuminate\Support\Facades\DB;

class IndexingRepository{

    public function getIndexed(){
        return DB::table('indexing AS i')
                        ->select(
                            'i.id AS index_id',
                            'i.url AS index_url',
                            'ip.id AS place_id',
                            'ip.type AS place_type')
                        ->leftJoin('indexing_view AS iv', 'iv.indexing_id','=', 'i.id')
                        ->leftJoin('indexing_place AS ip', 'iv.indexing_place_id','=', 'ip.id')
                        ->get();

    }

    public function getPlace(){
        return DB::table('indexing_place')
                ->select(
                    'id',
                    'type')
                ->get('type');
    }

    public function updateIndexPlace($url, $place){

        if(DB::table('indexing_view')
                ->where('indexing_id', $url->index_id)
                ->where('indexing_place_id', $place->id)
                ->doesntExist()){
                    DB::table('indexing_view')->insert([
                        'indexing_id' => $url->index_id,
                        'indexing_place_id' => $place->id]);
        }



    }

}
