<?php

/** @var \Laravel\Lumen\Routing\Router $router */

use App\Jobs\MacroComplexJob;

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'macro', 'as' => 'macro'], function ($router) {
    $router->get('/complex/', [
        'uses' =>'MacroCRMController@complex'
    ]);

    $router->get('/flat/', [
        'uses' =>'MacroCRMController@flat'
    ]);

});
