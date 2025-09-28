<?php
namespace App\Console\Commands;

use App\Jobs\Indexing\IndexingJob;
use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Queue;

class Indexing extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'indexing:all';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Индексация на поисковых площадках';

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
        Queue::push((new IndexingJob));
  }

  protected function commands()
  {
    require base_path('routes/console.php');
  }
}
