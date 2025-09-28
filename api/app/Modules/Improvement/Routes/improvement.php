<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'improvement', 'as' => 'improvement'], function ($router) {

    $router->get('/top-block/', [
        'uses' =>'ImprovementController@topBlock'
    ]);

    $router->get('/plan/', [
        'uses' =>'ImprovementController@plan'
    ]);

    $router->get('/slider/', [
        'uses' =>'ImprovementController@slider'
    ]);

    $router->get('/images-block/', [
        'uses' =>'ImprovementController@imagesBlock'
    ]);
});
