<?php

namespace App\Modules\Seo\Services\Content;

use App\Helper\ServicesContentGenerator;

class SeoTextContent extends ServicesContentGenerator{

    protected $images, $data;

    public function __construct($data) {
        $this->data = $data;
    }

    public function id(){
        return $this->data->id;
    }

    public function title(){
        return $this->data->title;
    }

    public function text(){
        return $this->data->text;
    }

    public function img(){
        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $this->data->image_id, $this->data->image_name);
        return $img == false ? '' : $img;
    }


}
