<?php

namespace App\Modules\Catalog\Services\Params;

use Illuminate\Support\Facades\Lang;

class CatalogComplexParam extends AbstractCatalogParam {

    public function getBlockData($seoData=null){
        return [
            '_id'=>$this->getNumberId(),
            'title'=>$this->getNum(),
            'seoTitle'=> $seoData->title ?? ''
        ];
    }

    public function getNumberId(){
        return (string) $this->data->complex_id;
    }

    public function getNum(){
        return $this->data->complex_title;
    }


    public function getVisual() {
        return [
            'visual' => self::collectionVisual([
                [
                    'imgId' => $this->data->complex_visual_image_id,
                    'imgName' => $this->data->complex_visual_image_name,
                    'viewBox' => $this->data->complex_visual_view_box,
                    'name' => "visual",
                    'title' => $this->getNum(),
                    'type' => 'desktop'
                ],
                [
                    'imgId' => $this->data->complex_sub_visual_image_id,
                    'imgName' => $this->data->complex_sub_visual_image_name,
                    'viewBox' => $this->data->complex_sub_visual_view_box,
                    'name' => "subVisual",
                    'title' => $this->getNum(),
                    'type' => 'desktop'
                ],
                [
                    'imgId' => $this->data->complex_plan_image_id,
                    'imgName' => $this->data->complex_plan_image_name,
                    'viewBox' => $this->data->complex_plan_view_box,
                    'name' => "plan",
                    'title' => $this->getNum(),
                    'type' => 'desktop'
                ],
        ])];
    }


    public function getPremiseFilterLink(){
        return $this->data->complex_view_link;
    }

    public function getViewOrder(){
        return $this->data->complex_view_order;
    }

    public function getPremiseTitle($count){
        switch ($this->data->flat_view_id) {
            case 1:
                $title = "{$count} ".plural($count,'квартира','квартиры','квартир')." в продаже";
            break;
            case 2:
                $title = "{$count} ".plural($count,'парковочное','парковочных','парковочных')." ".plural($count,'место','места','мест');
            break;
            case 3:
                $title = "Более ".number_format($count, 0, ',', ' ')." м² коммерческих площадей";
            break;
            case 4:
                $title = Lang::choice('{n: n % 10 > 0 && n % 10 < 2} :count кладовое помещение
                |{11} :count кладовых помещений
                |{n: n % 10 > 1} :count кладовых помещений
                |{n: n % 10 = 0} :count кладовых помещений', $count, [], 'ru');
            break;
        }
        return $title;
    }

    public function getViewBlock(){
        $image = \PCG\Files::getPath('/data/images/files/', 'upload', $this->data->complex_view_image_id, $this->data->complex_view_image_name);

        return[
            'title'=>$this->data->complex_view_title,
            'desc'=>$this->data->complex_view_text,
            'emptyDesc'=>$this->data->complex_view_empty_flat_text,
            'image'=>!empty($image) ? $image : $image
        ];
    }

}
