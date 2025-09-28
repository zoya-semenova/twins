<?php

namespace App\Modules\Infrastructure\Services;

use App\Modules\Infrastructure\Services\Filters\InfrastructureSearch;

class InfrastructureListServices extends AbstractInfrastructureServices{

    public function getData($request){

        $classContact = new InfrastructureSearch($this->repository->getInfrastructureList());
        $select = $classContact->apply($request->all());

        $rez = array_merge(
            $this->getItemData($select),
        );

        return  $rez;
    }

    protected function getItemData($select){
        $complexCoordinate = $this->repository->getComplexCoordinate();

        $optionsMap = [
            'center'=>[
                $complexCoordinate->latitude ?? 56.9104,
                 $complexCoordinate->longitude ?? 60.6177
            ],
            'zoom'=>$complexCoordinate->zoom ?? 13
        ];

        $rezArray = [];
        foreach ($select as $data) {
            $img = \PCG\Files::getPath('/data/images/files/', 'upload', $data->image_id, $data->image_name);
            $rezArray[$data->id]['type']= 'Feature';
            $rezArray[$data->id]['id']= $data->id;
            $rezArray[$data->id]['categoryId']= $data->categoryId;
            $rezArray[$data->id]['category']= $data->category;
            $rezArray[$data->id]['geometry']['type'] = 'Point';
            $rezArray[$data->id]['geometry']['coordinates'] = [$data->latitude, $data->longitude];
            $rezArray[$data->id]['properties']['hintContent'] = $data->title.' '.$data->address;
            $rezArray[$data->id]['properties']['type'] = $data->category;
            $rezArray[$data->id]['options']['iconLayout'] = 'default#imageWithContent';
            $rezArray[$data->id]['options']['iconFillColor'] = !empty($data->category_color) ? $data->category_color : '#F49A11';
            if ($img) {
                $rezArray[$data->id]['options']['iconImageHref'] = $img;
            }
            $rezArray[$data->id]['options']['iconImageSize'] = [22, 42];
            $rezArray[$data->id]['options']['iconImageOffset'] = [0, -42];

        }

        return [
            'options'=>$optionsMap,
            'objectList' => [
                'type'=> 'FeatureCollection',
                'features'=>array_values($rezArray)]
        ];
    }
}
