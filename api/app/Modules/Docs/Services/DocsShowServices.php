<?php

namespace App\Modules\Docs\Services;

use App\Helper\FunctionHelper;

class DocsShowServices extends AbstractDocsServices{

    public function getData(){
        $select = $this->repository->docsSelect();

        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $select->image_id, $select->image_name);
        $file = \PCG\Files::getPath('/data/images/files/', 'upload', $select->file_id, $select->file_name);

        $rezArray['text'] = $select->text;
        if($img){
            $rezArray['link'] = $select->link_image;
            $rezArray['image'] = $img;
        }
        if($file){
            $rezArray['fileTitle'] = $select->title_file;
            $rezArray['file'] = $file;
        }
        return  $rezArray;
    }

}
