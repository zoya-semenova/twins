<?php

namespace App\Modules\Catalog\Services\Params;

class CatalogFlatParam extends AbstractCatalogParam {

    public function getNumberId(){
        if(!empty($this->data->flat_order)){
            $flatId = $this->data->flat_id."_".$this->data->flat_order;
        }else{
            $flatId = (string) $this->data->flat_id;
        }
        return $flatId;
    }

    public function getId(){
        return ['_id'=>$this->getNumberId()];
    }

    public function getNum(){
        return $this->data->flat_num;
    }

    public function getArea(){
        return $this->data->flat_area;
    }

    public function getPrice(){
        return !empty($this->data->flat_price_action) ? $this->data->flat_price_action : $this->data->flat_price;
    }

    public function getOldPrice(){
        return !empty($this->data->flat_price_action) ? $this->data->flat_price : '';
    }

    public function getRoom(){
        return (string) $this->data->flat_room;
    }


    public function getNameStatus(){
        return $this->data->flat_status;
    }


    public function getTypeId(){
        return $this->data->flat_type_id;
    }

    public function getType(){
        return $this->data->flat_type;
    }

    public function getCommerceTypeId(){
        return $this->data->commerce_type_id;
    }


    public function getViewId(){
        return (string) $this->data->flat_view_id;
    }

    public function getView(){
        return (string) $this->data->flat_view;
    }

    public function getViewTitle(){
        return (string) $this->data->flat_view_title;
    }

    public function getComplexId(){
        return (string) $this->data->complex_id;
    }


    public function getPdfLink() {
        return self::CATALOG_PATH."{$this->data->floor_id}/{$this->data->flat_id}/pdf/";
    }

    public function getLink() {
        return self::CATALOG_PATH."{$this->data->floor_id}/{$this->data->flat_id}/";
    }

    public function getCharacteristicsId(){
        return (string) $this->data->flat_characteristics_id;
    }

    public function getCharacteristicsFromFlat(){
        return [
            '_id'=>$this->getCharacteristicsId(),
            'name'=>$this->data->flat_characteristics_title,
            'value'=>$this->data->flat_characteristics_value
        ];
    }

    public function getFurnitureImage(){
        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $this->data->flat_furniture_img_id, $this->data->flat_furniture_img_name);
        if($img){
            return [array_merge([
                '_id'=> (string) $this->data->flat_furniture_img_id,
                '_name'=>'furniture',
                'image'=>$img
            ],  $this->imageMeta())];
        }
        return [];
    }
    public function getNoFurnitureImage(){
        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $this->data->flat_no_furniture_img_id, $this->data->flat_no_furniture_img_name);
        if($img){
            return [array_merge([
                '_id'=> (string) $this->data->flat_no_furniture_img_id,
                '_name'=>'noFurniture',
                'image'=>$img,

            ],  $this->imageMeta())];
        }
        return [];
    }


    public function getVisualDesktop(){
        return [
            'desktop'=>[
                [
                    'path' => $this->data->flat_path,
                    '_name' => "2d",
                ],
            ]
        ];
    }

    public function getBlockVisual(){
        return $this->getVisualDesktop();
    }

    public function getBlockImage(){
        return array_merge(
            $this->getFurnitureImage(),
            $this->getNoFurnitureImage(),
        );
    }


    public function getBlockCommerceType(){
        return [
            '_id'=>$this->getCommerceTypeId(),
            'title'=>$this->data->commerce_type_title
        ];
    }

    public function getBlockStatus(){
        return [
            '_id'=>$this->data->flat_status_id,
            "_name"=>$this->getNameStatus(),
            'title'=>$this->data->flat_status_title
        ];
    }

    public function getBlockType(){
        if(!empty($this->getTypeId())){
            $rez = [
                '_id'=>$this->getTypeId(),
                'title'=>$this->getType()
            ];

            return ['flatType'=>$rez];
        }

        return [];
    }

    public function getBlockView(){
        return [
            '_id'=>$this->getViewId(),
            "_name"=>$this->getView(),
            'title'=>$this->getViewTitle()
        ];
    }

    public function getBlockRoom(){
        return [
            '_id'=>$this->getRoom(),
            'title'=>$this->getRoom()
        ];
    }

    public function getFlatPrice(){
        if($this->getNameStatus() != 'free'){
            return [];
        }
        return $this->collectionPrice([[
            'currency'=>'rub',
            'price'=>$this->getPrice(),
            'priceOld'=>$this->getOldPrice(),
        ]]);
    }

    public function getFeatureId(){
        return $this->data->flat_feature_id;
    }

    public function getFeatureTitle(){
        return $this->data->flat_feature_title;
    }

    public function getBlockFeature(){
        return [
            '_id'=>$this->data->flat_feature_id,
            'title'=>$this->data->flat_feature_title,
        ];
    }

    protected function imageMeta(){
        switch ($this->getRoom()) {
            case '0':
                $title = "студия";
                break;

            default:
                $title = $this->getRoom()."к";
                break;
        }
        $price = number_format($this->getPrice(), 0,'',' ');
        $title = "Квартира {$title} площадью {$this->getArea()} м² в новостройке на границе Уралмаша и Эльмаша № {$this->getNum()}";
        $alt = "В продаже квартира {$title} в новостройке Уралмаша от застройщика с отделкой под чистовую стоимостью {$price} ₽";

        return [
            'alt'=> $this->getViewId() == 1 ? $alt : "",
            'title'=> $this->getViewId() == 1 ? $title : ""
        ];
    }
}
