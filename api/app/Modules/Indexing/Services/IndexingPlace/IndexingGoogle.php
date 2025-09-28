<?php

namespace App\Modules\Indexing\Services\IndexingPlace;

use App\Modules\Indexing\Services\AbstractIndexingServices;
use Famdirksen\LaravelGoogleIndexing\LaravelGoogleIndexing;
use Illuminate\Support\Facades\Log;

class IndexingGoogle implements IndexingPlaceInterface{

    protected $url;

    public function getData(){
        Log::info('Google');
        foreach($this->url AS $url){
            try {
                $success = LaravelGoogleIndexing::create()->update($url->index_url);
                Log::info(json_encode($success));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
                return false;
            }
            return true;
        }
    }

    public function setUrl($url){
        $this->url = $url;
    }
}
