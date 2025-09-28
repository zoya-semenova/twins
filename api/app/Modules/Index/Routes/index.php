<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'index', 'as' => 'index'], function ($router) {

    $router->get('/top-block/', [
        'uses' =>'IndexController@topBlock'
    ]);

    $router->get('/images-block/', [
        'uses' =>'IndexController@imagesBlock'
    ]);

});
