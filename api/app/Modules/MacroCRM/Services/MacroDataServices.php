<?php

namespace App\Modules\MacroCRM\Services;

use App\Helper\FunctionHelper;
use App\Modules\MacroCRM\Services\ParamTraits\MacroObjectTrait;
use Illuminate\Support\Facades\Log;

class MacroDataServices extends AbstractMacroCRMServices{

    use MacroObjectTrait;

    private $crmUrl = 'https://api.macro.sbercrm.com/estate/get/';

    protected $macroFileStartFrom = '/data/livingStart.txt';

    protected $typeMacroPremises = '';
    /**
     * Настройки выборки их CRM
     *
     */
    protected function getObjectBody() {
        $macroParam = [
            'domain'=>$this->domain,
            'time'=>time(),
            'token'=>$this->getToken(),
            'type'=>$this->typeMacroPremises,
            'activity'=>'sell',
            'limit'=>1000,
            'withdeals'=>1, // Все помещения кроме забронированных
            'start_from'=>$this->startFrom,
        ];
        return $macroParam;
    }

    protected function macroFullData(){
        $this->getStartFrom();
        $this->macroFullData = json_decode(FunctionHelper::curl($this->crmUrl, $this->getObjectBody()));
    }

    protected function updateFromCrmData() {
        $flatArray = $this->getResultMacroObject();
        $this->updateFlat($flatArray);
    }

    protected function updateFlat($flattArray){
        if(!empty($flattArray)){
            $catalogCollection = $this->repository->getCatalogSelect();
            foreach($flattArray AS $flat){
                $flat = (object)$flat;

                $siteFlat = $catalogCollection->where('turn_crm_id', $flat->parent_id)
                                    ->where('crm_view_name', $flat->type)
                                    ->where('flat_num', $flat->num)
                                    ->where('floor_num', $flat->floor_num);

                if($flat->rooms > 1 && $flat->type == 'flat'){
                    $siteFlat = $siteFlat->where('flat_room', $flat->rooms);
                }

                $siteFlat = $siteFlat->first();

                if(!empty($siteFlat)){
                    $this->repository->updateFlat($siteFlat->flat_id, $flat);
                }
            }
        }

    }

}
