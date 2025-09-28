<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'payment', 'as' => 'payment','middleware' => 'sections'], function ($router) {
    $router->get('/list/', [
        'uses' =>'PaymentController@list'
    ]);

    $router->get('/top-block/', [
        'uses' =>'PaymentController@topBlock'
    ]);

});
