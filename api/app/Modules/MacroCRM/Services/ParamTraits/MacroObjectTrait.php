<?php

namespace App\Modules\MacroCRM\Services\ParamTraits;

use Illuminate\Support\Str;
use PCG\Files;

trait MacroObjectTrait{

    public function getResultMacroObject() {
        $fullJson = $this->macroFullData;
        $statusData = $this->repository->getStatus();
        $rez = [];
        $lastRecord = 0;

        foreach ($fullJson as $item) {
            if (isset($item->last_record_id)) {
                $lastRecord = $item->last_record_id;
                continue;
            }
            if(empty($item->category)){
                    continue;
            }

            $flatRez['id'] = $item->id;
            $flatRez['type'] = $item->category;

            if (boolval($item->is_sold)) {
                $flatRez['status']=$statusData->firstWhere('name','sold')->id;
            }

            if (boolval($item->is_reserved)) {
                $flatRez['status']=$statusData->firstWhere('name','reserved')->id;
            }

            if ($item->is_reserved == false && $item->is_sold == false) {
                $flatRez['status']=$statusData->firstWhere('name','free')->id;
            }

            $flatRez['num']=isset($item->geo_flatnum) ? $item->geo_flatnum : '';


            $flatRez['finishing']=$item->estate_restoration;
            $flatRez['area']=$item->estate_area_human;
            $flatRez['price']=$item->estate_price;
            $flatRez['price_action']=$item->estate_price_action;
            $flatRez['floor_num']=$item->estate_floor;
            $flatRez['rooms']=isset($item->estate_rooms) ? $item->estate_rooms : '';
            $flatRez['sale']=$item->is_hot;
            $flatRez['entrance']=isset($item->geo_house_entrance) ? $item->geo_house_entrance : '';

            if(Str::of($item->tags)->trim()->isNotEmpty()){
                $flatRez['tags'] = explode(',', $item->tags);
                $flatRez['tags_string'] = $item->tags;
            }else{
                $flatRez['tags'] = [];
                $flatRez['tags_string']= '';
            }
            if(Str::of($item->manager_phones)->trim()->isNotEmpty()){
                $flatRez['manager_name'] = $item->manager_name;
                $flatRez['manager_phone'] = $item->manager_phones;
            }

            if ($item->parent_id != 0) {
                $flatRez['parent_id']=$item->parent_id;
            }

            $rez[$item->id] = $flatRez;

            unset($flatRez);
        }

        $this->lastRecord = $lastRecord;
        Files::writeInFile($GLOBALS['engine_path'].$this->macroFileStartFrom, $lastRecord);
        $this->crmTableData($rez);
        return $rez;
    }
}
