<?php

namespace App\Modules\Docs\Repository;

use Illuminate\Support\Facades\DB;

class DocsRepository{

    public function docsSelect(){
        $select = DB::table('docs AS d')
                    ->select(
                            'd.text',
                            'd.link_image',
                            'd.title_file',

                            'fi.id AS image_id',
                            'fi.name AS image_name',

                            'fd.id AS file_id',
                            'fd.name AS file_name')
                    ->leftJoin('files AS fi', 'fi.id', '=', 'd.image')
                    ->leftJoin('files AS fd', 'fd.id','=', 'd.file_docs')
                    ->where('d.id', 1)
                    ->first();
        return $select;
    }

}
