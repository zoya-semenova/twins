<?php

namespace App\Jobs\Indexing;

use App\Jobs\Job;
use App\Modules\Indexing\Services\SenderIndexingPlace;
use Illuminate\Contracts\Queue\ShouldBeUnique;


class IndexingPlaceJob extends Job implements ShouldBeUnique
{
    protected $url,$place;

    public function __construct($indexingData) {
        $this->url = $indexingData['url'];
        $this->place = $indexingData['place'];
    }

    public function handle(){
        (new SenderIndexingPlace())->getData($this->url, $this->place);
    }
}
