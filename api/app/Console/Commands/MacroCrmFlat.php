<?php
namespace App\Console\Commands;

use App\Jobs\BuildFrontendJob;
use App\Jobs\Macro\MacroCommerceJob;
use App\Jobs\Macro\MacroLivingJob;
use App\Jobs\Macro\MacroUpdateZeroingCrmFlatId;
use App\Jobs\Macro\ClearCrmFlatNotExistJob;
use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Queue;

class MacroCrmFlat extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'macro:flat-crm';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Update flat from MacroCrm';

  /**
   * Create a new command instance.
   *
   * @return void
   */
  public function __construct()
  {
    parent::__construct();
  }

  /**
   * Execute the console command.
   *
   * @return mixed
   */
  public function handle(Schedule $schedule)
  {
        Queue::push((new MacroUpdateZeroingCrmFlatId));
        Queue::push((new MacroLivingJob));
        Queue::push((new MacroCommerceJob));
        Queue::pushOn('low',(new BuildFrontendJob));
        Queue::pushOn('low',(new ClearCrmFlatNotExistJob));
  }

  protected function commands()
  {
    require base_path('routes/console.php');
  }
}
