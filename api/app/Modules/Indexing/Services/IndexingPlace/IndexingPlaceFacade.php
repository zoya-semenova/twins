<?php

namespace App\Modules\Indexing\Services\IndexingPlace;

use App\Modules\Index\Repository\IndexRepository;
use App\Modules\Tracker\Repository\TrackerRepository;
use Illuminate\Support\Facades\Log;

class IndexingPlaceFacade implements IndexingPlaceInterface {

    protected  $class;

    public $repository;


	public function __construct($classPlace){

        $className = __NAMESPACE__.'\\Indexing'.ucfirst($classPlace);

        try {
            $this->class = new $className;
            return $this;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
	}

    public function getData(){
        return $this->class->getData();
    }

    public function setUrl($url){
        $this->class->setUrl($url);
        return $this;
    }

}
