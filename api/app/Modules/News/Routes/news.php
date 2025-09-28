<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'news', 'as' => 'news','middleware' => 'sections'], function ($router) {
    $router->get('/list/', [
        'uses' =>'NewsController@list'
    ]);
    $router->get('/show/', [
        'uses' =>'NewsController@show'
    ]);

});
