<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'infrastructure', 'as' => 'infrastructure'], function ($router) {

    $router->get('/top-block/', [
        'uses' =>'InfrastructureController@topBlock'
    ]);

    $router->get('/infrastructure/', [
        'uses' =>'InfrastructureController@list'
    ]);

    $router->get('/walking-distance/', [
        'uses' =>'InfrastructureController@walkingDistance'
    ]);

    $router->get('/slider/', [
        'uses' =>'InfrastructureController@slider'
    ]);

    $router->get('/images-block/', [
        'uses' =>'InfrastructureController@imagesBlock'
    ]);
});
