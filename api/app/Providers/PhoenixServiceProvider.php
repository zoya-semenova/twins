<?php

namespace App\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Регистрация классов из ЦМС
 */
class PhoenixServiceProvider extends ServiceProvider
{

    /**
     * Добавление классов из ЦМС
     * includes/components/classes
     * includes/components/traits
     *
     * @return void
     */
    public function register()
    {
        spl_autoload_register(function() {
            $engine_path =  config('globals.engine_path');
            $cmsClassDir = "{$engine_path}/includes/components/classes/";

            if(file_exists("{$cmsClassDir}../traits/CallNoExistMethods.trait.php")){
                require_once "{$cmsClassDir}../traits/CallNoExistMethods.trait.php";
            }
            $classNameArray = scandir($cmsClassDir);
            foreach($classNameArray AS $className){
                if ($className == '.' || $className == '..') {
                    continue;
                }
                $fileDir = "{$cmsClassDir}{$className}";
                if (file_exists($fileDir)) {
                    require_once $fileDir;
                }
            }

        });

        $this->includeFunction();


    }

    protected function includeFunction(){
        $engine_path = config('globals.engine_path');
        $cmsFunctionDir = "{$engine_path}/includes/components/functions/functions.lib.php";
        if(file_exists($cmsFunctionDir)){
            require_once $cmsFunctionDir;
        }
    }
}
