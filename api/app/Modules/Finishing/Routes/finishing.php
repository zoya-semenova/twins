<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'finishing', 'as' => 'finishing'], function ($router) {

    $router->get('/top-block/', [
        'uses' =>'FinishingController@topBlock'
    ]);

    $router->get('/default/', [
        'uses' =>'FinishingController@default'
    ]);

    $router->get('/images-block/', [
        'uses' =>'FinishingController@imagesBlock'
    ]);
});
