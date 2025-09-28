<?php

namespace App\Modules\Indexing\Services\IndexingPlace;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IndexingYandex implements IndexingPlaceInterface{

    protected $url;

    public function getData(){

        $site = parse_url(env('APP_URL'));

        $getJsonData = [
            'host' => $site['host'],
            'key'=>env('YANDEX_INDEX_KEY'),
            'urlList' =>$this->url];

        $headers = [
            'Content-Type'=>'application/json',
            'charset'=>'utf-8'
        ];

        $client = Http::withBody(json_encode($getJsonData),'application/json')
            ->withHeaders($headers)
            ->post('https://yandex.com/indexnow');

        $httpStatus = $client->status();
        $logData = ['platform'=>'yandex','status'=>$httpStatus, $client->json()];

        if($httpStatus == '202' || $httpStatus == '200'){
            Log::info($logData);
            return true;
        }else{
            Log::error($logData);
            return false;
        }

    }

    public function setUrl($url){
        foreach($url AS $urlData){
            $this->url[] = $urlData->index_url;
        }
    }
}
