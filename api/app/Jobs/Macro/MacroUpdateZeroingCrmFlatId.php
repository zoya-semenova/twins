<?php

namespace App\Jobs\Macro;

use App\Jobs\Job;
use App\Modules\MacroCRM\Repository\MacroCRMRepository;
use App\Modules\MacroCRM\Services\ResaleDataServices;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class MacroUpdateZeroingCrmFlatId extends Job implements ShouldBeUnique
{
    public function handle(MacroCRMRepository $macroCRMRepository){
        $macroCRMRepository->updateZeroingCrmFlatId();
    }
}
