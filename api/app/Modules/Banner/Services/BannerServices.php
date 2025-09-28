<?php

namespace App\Modules\Banner\Services;

use stdClass;

class BannerServices extends AbstractBannerServices{

    public function getData(){

        $select = $this->repository->getBanner();

        $rezArray['_id'] = $select->id ?? '';
        $rezArray['title'] = $select->title ?? '';
        $rezArray['subTitle'] = $select->sub_title ?? '';
        $rezArray['text'] = $select->text ?? '';
        $rezArray['btnTitle'] = $select->button_title ?? '';
        $rezArray['showBanner'] = !empty($select->show) && $select->show = "y"  ? true : false;


        return $rezArray;
    }
}
