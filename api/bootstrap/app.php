<?php

use Arquivei\LaravelPrometheusExporter\DatabaseServiceProvider;
use Arquivei\LaravelPrometheusExporter\PrometheusLumenRouteMiddleware;
use Laravel\Lumen\Routing\Router;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;

require_once __DIR__.'/../vendor/autoload.php';

(new Laravel\Lumen\Bootstrap\LoadEnvironmentVariables(
    dirname(__DIR__)
))->bootstrap();

date_default_timezone_set(env('APP_TIMEZONE', 'UTC'));

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| Here we will load the environment and create the application instance
| that serves as the central piece of this framework. We'll use this
| application as an "IoC" container and router for this framework.
|
*/

$app = new Laravel\Lumen\Application(
    dirname(__DIR__)
);


$app->withFacades();

$app->withEloquent();

/*
|--------------------------------------------------------------------------
| Register Container Bindings
|--------------------------------------------------------------------------
|
| Now we will register a few bindings in the service container. We will
| register the exception handler and the console kernel. You may add
| your own bindings here if you like or you can make another file.
|
*/

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

/*
|--------------------------------------------------------------------------
| Register Config Files
|--------------------------------------------------------------------------
|
| Now we will register the "app" configuration file. If the file exists in
| your configuration directory it will be loaded; otherwise, we'll load
| the default version. You may register other files below as needed.
|
*/

$app->configure('globals');
$app->configure('cors');
$app->configure('laravel-google-indexing');

/*
|--------------------------------------------------------------------------
| Register Middleware
|--------------------------------------------------------------------------
|
| Next, we will register the middleware with the application. These can
| be global middleware that run before and after each request into a
| route or middleware that'll be assigned to some specific routes.
|
*/

 $app->routeMiddleware([
    'sections'=>App\Http\Middleware\SectionsMiddleware::class,
 ]);
 if(getenv('APP_DEBUG') == true){
    $app->middleware([Fruitcake\Cors\HandleCors::class]);
 }
 $app->middleware([
    PrometheusLumenRouteMiddleware::class,
]);
// $app->middleware([
//     App\Http\Middleware\ExampleMiddleware::class
// ]);

// $app->routeMiddleware([
//     'auth' => App\Http\Middleware\Authenticate::class,
// ]);

/*
|--------------------------------------------------------------------------
| Register Service Providers
|--------------------------------------------------------------------------
|
| Here we will register all of the application's service providers which
| are used to bind services into the container. Service providers are
| totally optional, so you are not required to uncomment this line.
|
*/

$app->register(App\Providers\PhoenixServiceProvider::class);
$app->register(App\Providers\RouteServiceProvider::class);
$app->register(Fruitcake\Cors\CorsServiceProvider::class);

$app->register(Arquivei\LaravelPrometheusExporter\PrometheusServiceProvider::class);
//$app->register(Arquivei\LaravelPrometheusExporter\GuzzleServiceProvider::class);
$app->register(DatabaseServiceProvider::class);
//$app->register(App\Providers\AppServiceProvider::class);
// $app->register(App\Providers\AuthServiceProvider::class);
// $app->register(App\Providers\EventServiceProvider::class);

/*
|--------------------------------------------------------------------------
| Load The Application Routes
|--------------------------------------------------------------------------
|
| Модульная система построения приложения.
| Modules
|   ---ModuleName_1
|       ---Controllers - Вывод данных в роут
|       ---Repository - Запросы к БД
|       ---Routes - Роуты для данного модуля
|       ---Services - Логика работы модуля
|   ---ModuleName_2
|       ---Controllers - Вывод данных в роут
|       ---Repository - Запросы к БД
|       ---Routes - Роуты для данного модуля
|       ---Services - Логика работы модуля
|
|
|
*/
$modulesPath = glob(base_path('app/Modules/*'));

foreach($modulesPath AS $modulePath){
    $moduleName = basename($modulePath);
        $app->router->group([
            'prefix' => 'api',
            'namespace' => "App\Modules\\$moduleName\\Controllers",
        ],  function($router) use($moduleName) {
            $routesPath = glob(base_path("app/Modules/$moduleName/Routes/*"));
             foreach($routesPath AS $routePath){
                require_once $routePath;
            }
        });
}

/**
 * Определений переменных для работы со средой ЦМС
 *
 */
$GLOBALS['engine_path'] = dirname(__DIR__).'/..';
$GLOBALS['SITE_URL'] = getenv('APP_URL');

if(getenv('APP_DEBUG') == true){
    if(!defined('DEVELOPER_MODE')){
        define('DEVELOPER_MODE', true);
    }
    if(!defined('FULL_PATH_MODE')){
        define('FULL_PATH_MODE', true);
    }
}else{
    if(!defined('DEVELOPER_MODE')){
        define('DEVELOPER_MODE', false);
    }
}

return $app;
