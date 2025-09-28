<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'mop', 'as' => 'mop'], function ($router) {

    $router->get('/top-block/', [
        'uses' =>'MopController@topBlock'
    ]);

    $router->get('/text-block/', [
        'uses' =>'MopController@textBlock'
    ]);

});
