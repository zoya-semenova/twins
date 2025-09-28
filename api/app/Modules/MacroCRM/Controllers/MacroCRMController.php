<?php

namespace App\Modules\MacroCRM\Controllers;

use App\Jobs\Macro\MacroCommerceJob;
use App\Jobs\Macro\MacroComplexJob;
use App\Jobs\Macro\MacroFlatJob;
use App\Jobs\Macro\MacroLivingJob;
use App\Jobs\Macro\MacroResaleJob;
use App\Jobs\Macro\MacroUpdateZeroingCrmFlatId;
use App\Modules\MacroCRM\Services\CommerceDataServices;
use App\Modules\MacroCRM\Services\ComplexDataServices;
use App\Modules\MacroCRM\Services\LivingDataServices;
use App\Modules\MacroCRM\Services\ResaleDataServices;
use Illuminate\Support\Facades\Queue;
use Laravel\Lumen\Routing\Controller as BaseController;

/**
 * Контролер и роуты используются чисто для запуска джобов и для первичной отладки.
 */
class MacroCRMController extends BaseController{

    protected   $complexDataServices,
                $livingDataServices,
                $commerceDataServices;

    public function __construct(ComplexDataServices $complexDataServices,
                                LivingDataServices $livingDataServices,
                                CommerceDataServices $commerceDataServices)
    {
        $this->complexDataServices = $complexDataServices;
        $this->livingDataServices = $livingDataServices;
        $this->commerceDataServices = $commerceDataServices;
    }

    public function complex(){
        Queue::push(new MacroComplexJob);
    }

    public function flat(){
        Queue::push((new MacroUpdateZeroingCrmFlatId));
        Queue::push((new MacroLivingJob));
        Queue::push((new MacroCommerceJob));
    }
}
