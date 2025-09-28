<?php

namespace App\Modules\Catalog\Services\Params;

class CatalogSectionParam extends AbstractCatalogParam {

    public function getBlockData(){
        return [
            '_id'=>$this->getNumberId(),
            'title'=>$this->getNum(),
        ];
    }

    public function getNumberId(){
        return (string) $this->data->section_id;
    }

    public function getNum(){
        return $this->data->section_num;
    }

    public function getAngle(){
        return $this->data->section_angle;
    }

    public function getStreet() {
        return $this->collectionStreet([
            'top' => $this->data->section_top_street,
            'right' => $this->data->section_right_street,
            'bottom' => $this->data->section_bottom_street,
            'left' => $this->data->section_left_street,
        ]);
    }
}
