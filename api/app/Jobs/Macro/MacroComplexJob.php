<?php

namespace App\Jobs\Macro;

use App\Jobs\Job;
use App\Modules\MacroCRM\Services\ComplexDataServices;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class MacroComplexJob extends Job implements ShouldBeUnique
{
    public function handle(){
       new ComplexDataServices;
    }
}
