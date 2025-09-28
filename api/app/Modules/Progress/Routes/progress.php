<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'progress', 'as' => 'progress'], function ($router) {

    $router->get('/list/', [
        'uses' =>'ProgressController@list'
    ]);

    $router->get('/show/', [
        'uses' =>'ProgressController@show'
    ]);
});
