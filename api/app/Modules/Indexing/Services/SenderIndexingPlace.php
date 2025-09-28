<?php

namespace App\Modules\Indexing\Services;

use App\Modules\Indexing\Services\IndexingPlace\IndexingPlaceFacade;
use Illuminate\Support\Facades\Log;

class SenderIndexingPlace extends AbstractIndexingServices{


    /**
     * Отправка сформированного сообщения в чат
     *
     * @param array $departmentData
     * @param array $trackerData
     * @return void
     */
    public function getData($url,
                            $place){

           $send = (new IndexingPlaceFacade($place->type))
                        ->setUrl($url)
                        ->getData();

            if($send){
                foreach($url AS $urlData){
                    $this->repository->updateIndexPlace($urlData, $place);
                }

            }
    }

}
