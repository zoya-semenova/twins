<?php

namespace App\Modules\Progress\Repository;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProgressRepository{

    public function getProgress(){
        $select = DB::table('progress AS p')
                    ->select(
                        'p.id',
                        'p.title',
                        'f.id AS preview_id',
                        'f.name AS preview_name')
                    ->leftJoin('files AS f', 'p.preview_img', '=', 'f.id')
                    ->orderBy('p.order');
        return $select;
    }

    public function getImageProgress(){
        $select = DB::table('progress_images AS pi')
                    ->select('p.id AS progress_id',
                            'p.title',
                            'pi.id AS id')
                    ->leftJoin('progress AS p', 'p.id', '=', 'pi.progress_id');
        return $select;
    }

    public function getImageProgressCount(){
        $select = DB::table('progress_images AS pi')
                ->select('pi.progress_id AS id')
                ->selectRaw('COUNT(pi.id) AS count')
                ->groupBy('pi.progress_id')
                ->get();
        return $select;
    }

}
