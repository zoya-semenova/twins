<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'banner', 'as' => 'banner'], function ($router) {
    $router->get('/show/', [
        'uses' =>'BannerController@show'
    ]);

});
