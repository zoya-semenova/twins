<?php

namespace App\Console;

use App\Jobs\Macro\MacroCommerceJob;
use App\Jobs\Macro\MacroComplexJob;
use App\Jobs\Macro\MacroLivingJob;
use App\Jobs\Macro\MacroResaleJob;
use App\Jobs\Macro\MacroUpdateZeroingCrmFlatId;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Queue;
use Laravel\Lumen\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        'App\Console\Commands\MacroCrmFlat',
        'App\Console\Commands\MacroCrmComplex',
        'App\Console\Commands\BuildFrontend',
        'App\Console\Commands\Indexing'
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('macro:flat-crm')->hourly();
        $schedule->command('macro:complex')->daily();
        $schedule->command('indexing:all')->daily();
    }
}
