<?php

namespace App\Jobs\Macro;

use App\Jobs\Job;
use App\Modules\MacroCRM\Repository\MacroCRMRepository;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class ClearCrmFlatNotExistJob extends Job implements ShouldBeUnique
{
    public function handle(MacroCRMRepository $macroCRMRepository){
        $macroCRMRepository->clearNotExistCrmFlat();
    }
}
