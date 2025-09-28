<?php

namespace App\Modules\Catalog\Services\Params;

use stdClass;

class CatalogTurnParam extends AbstractCatalogParam {

    const STATUS_NEW = 1;
    const STATUS_PROGRESS = 2;
    const STATUS_READY = 3;

    public function getStatus(){
        return [
            self::STATUS_NEW => [
                "_id" => self::STATUS_NEW,
                "title" => "Дом проектируется",
                "_showFinishDate" => false,
                "_followLink" => false
            ],
            self::STATUS_PROGRESS => [
                "_id" => self::STATUS_PROGRESS,
                "title" => "В процессе постройки",
                "_showFinishDate" => true,
                "_followLink" => true
            ],
            self::STATUS_READY => [
                "_id" => self::STATUS_READY,
                "title" => "Дом сдан",
                "_showFinishDate" => false,
                "_followLink" => true
            ]
        ];
    }

    public function getBlockData(){
        return [
            '_id'=>$this->getNumberId(),
            'title'=>$this->getTitle(),
            'ready'=>$this->getReady(),
        ];
    }


    public function getBlockFullData(){
        return array_merge(
            $this->getBlockData(),
            [
                'num'=>$this->getNum(),
                'link'=>$this->getLink(),
            ]
        );

    }

    public function getBlockDistrict(){
            return [
                '_id'=>(string) $this->data->district_id,
                'title'=>$this->data->district_title,
                'type' => 'geolocation'
            ];
    }

    public function getBlockAction(){
            return [
                '_id'=>"999",
                'title'=>'Акция',
                'type' => 'action'
            ];
    }

    public function getBlockShowKeys(){
        return [
            '_id'=>"777",
            'title'=>'Выдача ключей',
            'type' => 'keys'
        ];
    }

    public function getNumberId(){
        return (string) $this->data->turn_id;
    }

    public function getNum(){
        return $this->data->turn_num;
    }

    public function getTitle(){
        return $this->data->turn_title;
    }

    public function getReady(){
        return $this->getReadyData($this->data->turn_ready);
    }

    public function getLink(){
        return self::CATALOG_PATH."{$this->data->complex_id}/";
    }

    public function getVisualDesc(){
        return ['visualDesc'=>$this->data->turn_plan_desc];
    }

    public function getVisual() {
        return [
            'visual' => self::collectionVisual([
                [
                    'imgId' => (string) $this->data->turn_image_id,
                    'imgName' => $this->data->turn_image_name,
                    'viewBox' => $this->data->turn_view_box,
                    'name' => "2d",
                    'title' => "",
                    'type' => 'desktop'
                ],
        ])];
    }

    public function getVisualInfo() {
        $rez = self::collectionVisualInfo([
                    [
                        'type' => 'desktop',
                        'path' => $this->data->turn_plan_path,
                        'name' => 'plan',
                    ]
                ]);

        return ['visualInfo' => $rez];
    }

    public function getImageCoordinates() {
        $rez = [
            'topLeft'=>[
                'x'=>$this->data->turn_image_top_left_x,
                'y'=>$this->data->turn_image_top_left_y
            ],
            'bottomRight'=>[
                'x'=>$this->data->turn_image_bottom_right_x,
                'y'=>$this->data->turn_image_bottom_right_y
            ]
        ];

        return ['visualImagePosition' => $rez];
    }

    public function getOptionalProps() {
        $rez = array_merge(
            $this->getImageCoordinates(),
            $this->getVisualDesc()
        );

        return ['optionalProps' => $rez];
    }
}
