<?php

namespace App\Jobs;

use App\Jobs\Job;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\Log;

class BuildFrontendJob extends Job implements ShouldBeUnique
{
    public function handle(){
        global $engine_path;
        Log::info('Запуск пересборки проекта');
        front_build($engine_path, getenv('APP_DEBUG'), env('APP_URL'), true);
    }
}
