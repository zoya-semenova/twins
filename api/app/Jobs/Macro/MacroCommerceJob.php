<?php

namespace App\Jobs\Macro;

use App\Jobs\Job;
use App\Modules\MacroCRM\Services\CommerceDataServices;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;

class MacroCommerceJob extends Job implements ShouldBeUnique
{
    public function handle(){
        $flatClass = new CommerceDataServices;
        Log::info($flatClass->getLastRecord());
        if($flatClass->getLastRecord() != 0){
            Queue::push(new MacroCommerceJob);
        }
    }
}
