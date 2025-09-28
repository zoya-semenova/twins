<?php

namespace App\Modules\Catalog\Services\Params;

class CatalogFloorParam extends AbstractCatalogParam {

    public function getBlockData(){
        return [
            '_id'=>$this->getNumberId(),
            'title'=>$this->getNum(),
        ];
    }

    public function getNumberId(){
        return (string) $this->data->floor_id;
    }

    public function getNum(){
        return $this->data->floor_num;
    }

    public function getLink(){
        return ['link'=>self::CATALOG_PATH."{$this->data->floor_id}/"];
    }


    public function getVisual() {
        return ['visual' => self::collectionVisual([
            [
                'imgId' => $this->data->floor_img_id,
                'imgName' => $this->data->floor_img_name,
                'viewBox' => $this->data->floor_view_box,
                'name' => "2d",
                'title' => "",
                'type' => 'desktop'
            ],
        ])];
    }

    public function getVisualInfo() {
        $rez = self::collectionVisualInfo([
            [
                'path' => $this->data->floor_visual_path,
                'name' => 'visual',
                'type' => 'desktop'
            ],
            [
                'type' => 'desktop',
                'path' => $this->data->floor_sub_visual_path,
                'name' => 'subVisual',
            ]
        ]);

        return ['visualInfo' => $rez];
    }

    public function getVisualDesktop(){
        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $this->data->floor_image_id, $this->data->floor_image_name);

        return [
            'desktop'=>[
                [
                    '_name' => '2d',
                    'title' => '',
                    'viewBox' => $this->data->floor_image_viewBox,
                    'img' => $img ? $img : '',
                ]
            ]
        ];
    }
}
