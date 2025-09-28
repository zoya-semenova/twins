<?php

namespace App\Modules\Advantages\Services\Content;

use App\Helper\ServicesContentGenerator;

class AdvantagesListContent extends ServicesContentGenerator{

    protected $images, $data;

    public function __construct($data) {
        $this->data = $data['data'];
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

    public function icon(){
        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $this->data->image_id, $this->data->image_name);
        return $img == false ? '' : $img;
    }


}
