<?php

namespace App\Modules\Index\Services;

use Carbon\Carbon;

class IndexTopServices extends AbstractIndexServices{

    public function getData($request){

        $select =  $this->repository->getTopBlock();

        $rezArray['shield'] = $this->repository->getShield();
        $rezArray['timer'] = $this->checkData($select->date_end);
        $rezArray['title'] = $select->num;
        $rezArray['desc'] = $select->text;
        $rezArray['descLink'] = $select->link;
        $rezArray['button'] = 'Подобрать квартиру';
        $rezArray['link'] = '/filters/';


        $img = \PCG\Files::getPath('/data/images/files/', 'upload', $select->image_id, $select->image_name);
        if($img){
             $rezArray['images']['desktop'] = $img;
        }

        $imgTablet = \PCG\Files::getPath('/data/images/files/', 'upload', $select->image_tablet_id, $select->image_tablet_name);
        if($imgTablet){
             $rezArray['images']['tablet'] = $imgTablet;
        }

        $imgMobile = \PCG\Files::getPath('/data/images/files/', 'upload', $select->image_mobile_id, $select->image_mobile_name);
        if($imgMobile){
             $rezArray['images']['mobile'] = $imgMobile;
        }

        return  $rezArray;
    }

    protected function checkData($date){
        $dbDate = $date == '0000-00-00 00:00:00' ? '' : $date;
        if(!empty($dbDate) && $dbDate < Carbon::now()->format('Y-m-d H:i:s')){
            return '';
        }
        return $dbDate;

    }

}
