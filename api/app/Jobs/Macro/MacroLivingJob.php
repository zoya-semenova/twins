<?php

namespace App\Jobs\Macro;

use App\Jobs\Job;
use App\Modules\MacroCRM\Services\LivingDataServices;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;

class MacroLivingJob extends Job implements ShouldBeUnique
{
    public function handle(){
        $flatClass = new LivingDataServices;
        Log::info($flatClass->getLastRecord());
        if($flatClass->getLastRecord() != 0){
            Queue::push(new MacroLivingJob);
        }
    }
}
