<?php

namespace App\Modules\Indexing\Services\IndexingPlace;

interface IndexingPlaceInterface {

    /**
     *
     *
     * @return bool
     */
    public function getData();

    public function setUrl($url);

}
