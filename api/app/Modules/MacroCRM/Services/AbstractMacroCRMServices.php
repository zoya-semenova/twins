<?php

namespace App\Modules\MacroCRM\Services;

use App\Modules\MacroCRM\Repository\MacroCRMRepository;

abstract class AbstractMacroCRMServices{

    protected $macroFullData,
                $repository,
                $secret,
                $domain,
                $lastRecord,
                $macroFileStartFrom;

    protected $startFrom = 0;

    public function __construct(
    ) {
        $this->secret = env('MACRO_SECRET');
        $this->domain = env('MACRO_DOMAIN');
        $this->repository = new MacroCRMRepository;
        $this->macroFullData();
        $this->updateFromCrmData();
    }

    protected abstract function macroFullData();

    protected abstract function getObjectBody();

    protected abstract function updateFromCrmData();


    protected function getToken() {
        return md5($this->domain.time().$this->secret);
    }

    protected function getStartFrom() {
        $fileData = $GLOBALS['engine_path'].$this->macroFileStartFrom;
        if (file_exists($fileData)) {
            $data =  file($fileData);
            $this->startFrom = $data[0];
        }
    }

    public function getLastRecord() {
        return $this->lastRecord;
    }

    protected function crmTableData($flattArray){
        if(!empty($flattArray)){
            foreach($flattArray AS $flat){
                $this->repository->onDuplicateKeyUpdateCrmPremises($flat);
            }
        }

    }
}
