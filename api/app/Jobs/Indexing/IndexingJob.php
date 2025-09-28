<?php

namespace App\Jobs\Indexing;

use App\Jobs\Job;
use App\Modules\Indexing\Services\ListPlaceServices;
use App\Modules\Indexing\Services\PlacesServices;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\Queue;

class IndexingJob extends Job implements ShouldBeUnique
{
    public function handle(){
        $placeClass = (new PlacesServices());
        foreach($placeClass->getData() AS $place){
            $urlArray = (new ListPlaceServices())->getData($place);
            Queue::push(new IndexingPlaceJob(['url'=>$urlArray, 'place'=>$place]));
        }

    }
}
