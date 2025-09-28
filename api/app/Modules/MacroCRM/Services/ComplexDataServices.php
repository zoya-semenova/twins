<?php

namespace App\Modules\MacroCRM\Services;

use App\Helper\FunctionHelper;
use PCG\Files;

class ComplexDataServices extends AbstractMacroCRMServices{

    private $crmUrl = 'https://api.macro.sbercrm.com/estate/group/getComplexes/';

    protected $macroFileData = '/data/complexInfo.txt';

    protected function getObjectBody() {
        return [
            'domain'=>$this->domain,
            'time'=>time(),
            'token'=>$this->getToken(),
        ];
    }

    protected function macroFullData(){
        $this->macroFullData = json_decode(FunctionHelper::curl($this->crmUrl, $this->getObjectBody()));
    }

    protected function updateFromCrmData() {
        $string = implode("\r\n", $this->getHouseInfo());
        Files::writeInFile($GLOBALS['engine_path'].$this->macroFileData, $string);
    }

    protected function getHouseInfo() {
        $dataArray = $this->macroFullData;
        $rez = [];
        if (!empty($dataArray)) {
            foreach ($dataArray->complexes as $complex) {
                if (!empty($complex->houses)) {
                    foreach ($complex->houses as $house) {
                        $rez[] = "ID помещения: {$house->id} - {$house->name}";
                    }
                }
            }
        }

        return $rez;
    }
}
