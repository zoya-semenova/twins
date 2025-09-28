<?php
namespace App\Console\Commands;

use App\Jobs\Macro\MacroCommerceJob;
use App\Jobs\Macro\MacroComplexJob;
use App\Jobs\Macro\MacroLivingJob;
use App\Jobs\Macro\MacroResaleJob;
use App\Jobs\Macro\MacroUpdateZeroingCrmFlatId;
use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Queue;

class MacroCrmComplex extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'macro:complex';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Update complex from MacroCrm';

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
    Queue::push((new MacroComplexJob));
  }

  protected function commands()
  {
    require base_path('routes/console.php');
  }
}
